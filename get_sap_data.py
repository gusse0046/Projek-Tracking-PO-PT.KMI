#!/usr/bin/env python3
"""
SAP RFC Data Fetcher - Complete Version
========================================
Script untuk mengambil data dari SAP RFC Y_MONITOR_SO
Includes: health check, connection test, and data fetching

Usage:
    python3 get_sap_data.py --health                    # Health check
    python3 get_sap_data.py --test-connection           # Test SAP connection
    python3 get_sap_data.py --check-network             # Check network connectivity
    python3 get_sap_data.py --buyer B0007               # Fetch data for one buyer
    python3 get_sap_data.py --all                       # Fetch all buyers
    python3 get_sap_data.py --sap-code 1000000008       # Fetch by SAP code
"""

import sys
import json
import argparse
import socket
import time
from datetime import datetime
from typing import Dict, List, Optional

try:
    from pyrfc import Connection
    PYRFC_AVAILABLE = True
except ImportError:
    PYRFC_AVAILABLE = False
    print("⚠️  Warning: pyrfc not installed!")
    print("Install with: pip install pynwrfc")

# ============================================================================
# KONFIGURASI SAP
# ============================================================================

SAP_CONFIG = {
    'ashost': '192.168.254.154',
    'sysnr': '01',                    # System number 01 (Port 3301)
    'client': '300',
    'user': 'basis',                  # Lowercase 'basis'
    'passwd': '123itthebest',         # <-- GANTI dengan password yang benar jika beda
    'lang': 'EN',
    # No SAP Router needed for direct connection
}

# ============================================================================
# MAPPING BUYER CODE
# ============================================================================

BUYER_MAPPING = {
    'B0001': '1000000001',  # ETHAN ALLEN OPERATIONS, INC.
    'B0002': '1000000002',  # CENTURY FURNITURE
    'B0003': '1000000003',  # BRUNSWICK BILLIARDS-LIFE FITNESS
    'B0004': '1000000005',  # VANGUARD FURNITURE
    'B0005': '1000000007',  # HICKORY CHAIR, LLC
    'B0006': '1000000042',  # THE UTTERMOST CO.
    'B0007': '1000000008',  # CRATE&BARREL
    'B0008': '1000000009',  # ARHAUS
}

BUYER_NAMES = {
    '1000000001': 'ETHAN ALLEN OPERATIONS, INC.',
    '1000000002': 'CENTURY FURNITURE',
    '1000000003': 'BRUNSWICK BILLIARDS-LIFE FITNESS',
    '1000000005': 'VANGUARD FURNITURE',
    '1000000007': 'HICKORY CHAIR, LLC',
    '1000000042': 'THE UTTERMOST CO.',
    '1000000008': 'CRATE&BARREL',
    '1000000009': 'ARHAUS',
}

# ============================================================================
# HEALTH CHECK FUNCTIONS
# ============================================================================

def health_check():
    """Comprehensive health check"""
    print("\n" + "="*70)
    print("🏥 HEALTH CHECK")
    print("="*70)
    
    health_status = {
        'timestamp': datetime.now().isoformat(),
        'status': 'healthy',
        'checks': {}
    }
    
    # Check 1: Python version
    print("\n1️⃣  Python Environment")
    py_version = f"{sys.version_info.major}.{sys.version_info.minor}.{sys.version_info.micro}"
    print(f"   Version: {py_version}")
    health_status['checks']['python_version'] = py_version
    
    # Check 2: pyrfc availability
    print("\n2️⃣  pyrfc Library")
    if PYRFC_AVAILABLE:
        print("   ✅ pyrfc is installed")
        health_status['checks']['pyrfc'] = 'installed'
    else:
        print("   ❌ pyrfc is NOT installed")
        health_status['checks']['pyrfc'] = 'not_installed'
        health_status['status'] = 'degraded'
    
    # Check 3: SAP Config
    print("\n3️⃣  SAP Configuration")
    print(f"   Host: {SAP_CONFIG['ashost']}")
    print(f"   Client: {SAP_CONFIG['client']}")
    print(f"   User: {SAP_CONFIG['user']}")
    has_password = SAP_CONFIG['passwd'] != 'YOUR_SAP_PASSWORD'
    print(f"   Password: {'✅ Configured' if has_password else '❌ Not configured'}")
    health_status['checks']['sap_config'] = {
        'host': SAP_CONFIG['ashost'],
        'client': SAP_CONFIG['client'],
        'password_configured': has_password
    }
    if not has_password:
        health_status['status'] = 'unhealthy'
    
    # Check 4: Buyer mapping
    print("\n4️⃣  Buyer Mapping")
    print(f"   Total buyers mapped: {len(BUYER_MAPPING)}")
    print(f"   Buyers: {', '.join(BUYER_MAPPING.keys())}")
    health_status['checks']['buyer_mapping'] = {
        'count': len(BUYER_MAPPING),
        'buyers': list(BUYER_MAPPING.keys())
    }
    
    print("\n" + "="*70)
    print(f"📊 Overall Status: {health_status['status'].upper()}")
    print("="*70 + "\n")
    
    return health_status

def check_network():
    """Check network connectivity to SAP"""
    print("\n" + "="*70)
    print("🌐 NETWORK CONNECTIVITY CHECK")
    print("="*70)
    
    sap_host = SAP_CONFIG['ashost']
    sap_port = 3300  # SAP Gateway default port
    
    results = {
        'timestamp': datetime.now().isoformat(),
        'sap_host': sap_host,
        'checks': {}
    }
    
    # Test 1: DNS Resolution
    print(f"\n1️⃣  DNS Resolution for {sap_host}")
    try:
        ip = socket.gethostbyname(sap_host)
        print(f"   ✅ Resolved to: {ip}")
        results['checks']['dns'] = {'status': 'ok', 'ip': ip}
    except socket.gaierror as e:
        print(f"   ❌ Cannot resolve hostname: {e}")
        results['checks']['dns'] = {'status': 'failed', 'error': str(e)}
        return results
    
    # Test 2: Port 3300 (SAP Gateway)
    print(f"\n2️⃣  SAP Gateway Port ({sap_port})")
    try:
        sock = socket.socket(socket.AF_INET, socket.SOCK_STREAM)
        sock.settimeout(5)
        result = sock.connect_ex((sap_host, sap_port))
        sock.close()
        
        if result == 0:
            print(f"   ✅ Port {sap_port} is OPEN and reachable")
            results['checks']['sap_gateway'] = {'status': 'open', 'port': sap_port}
        else:
            print(f"   ❌ Port {sap_port} is CLOSED or filtered (Error: {result})")
            print(f"   💡 This is likely why RFC connection fails!")
            results['checks']['sap_gateway'] = {'status': 'closed', 'port': sap_port, 'error_code': result}
    except Exception as e:
        print(f"   ❌ Error checking port: {str(e)}")
        results['checks']['sap_gateway'] = {'status': 'error', 'error': str(e)}
    
    # Test 3: Other common SAP ports
    print(f"\n3️⃣  Other SAP Ports on {sap_host}")
    other_ports = {
        3200: 'SAP Dispatcher',
        3600: 'SAP Message Server',
        8000: 'SAP ICM HTTP',
    }
    
    port_results = {}
    for port, description in other_ports.items():
        try:
            sock = socket.socket(socket.AF_INET, socket.SOCK_STREAM)
            sock.settimeout(2)
            result = sock.connect_ex((sap_host, port))
            sock.close()
            status = "✅ OPEN" if result == 0 else "❌ CLOSED"
            print(f"   Port {port:4d} ({description:25s}): {status}")
            port_results[port] = 'open' if result == 0 else 'closed'
        except Exception as e:
            print(f"   Port {port:4d} ({description:25s}): ❌ ERROR")
            port_results[port] = 'error'
    
    results['checks']['other_ports'] = port_results
    
    # Test 4: Check if SAP Router is configured
    if 'saprouter' in SAP_CONFIG:
        print(f"\n4️⃣  SAP Router Check")
        print(f"   Router configured: {SAP_CONFIG['saprouter']}")
        results['checks']['sap_router'] = {
            'configured': True,
            'router': SAP_CONFIG['saprouter']
        }
    else:
        print(f"\n4️⃣  SAP Router: Not configured (using direct connection)")
        results['checks']['sap_router'] = {'configured': False}
    
    print("\n" + "="*70)
    
    return results

def test_connection():
    """Test RFC connection to SAP"""
    print("\n" + "="*70)
    print("🔌 SAP RFC CONNECTION TEST")
    print("="*70)
    
    if not PYRFC_AVAILABLE:
        print("\n❌ Cannot test RFC connection - pyrfc not installed")
        print("   Install with: pip install pynwrfc")
        return {'status': 'failed', 'error': 'pyrfc not installed'}
    
    # Check password configured
    if SAP_CONFIG['passwd'] == 'YOUR_SAP_PASSWORD':
        print("\n❌ SAP password not configured!")
        print("   Edit script and set SAP_CONFIG['passwd']")
        return {'status': 'failed', 'error': 'password not configured'}
    
    results = {
        'timestamp': datetime.now().isoformat(),
        'config': {k: v if k != 'passwd' else '***' for k, v in SAP_CONFIG.items()},
        'tests': []
    }
    
    print("\n📋 Configuration:")
    for key, value in SAP_CONFIG.items():
        display_value = '***' if key == 'passwd' else value
        print(f"   {key:15s}: {display_value}")
    
    # Test 1: Basic Connection
    print("\n1️⃣  Testing Basic Connection...")
    test_result = {'test': 'basic_connection'}
    try:
        start_time = time.time()
        conn = Connection(**SAP_CONFIG)
        elapsed = time.time() - start_time
        
        print(f"   ✅ Connection SUCCESS! (took {elapsed:.2f}s)")
        test_result['status'] = 'success'
        test_result['elapsed'] = elapsed
        
        # Test 2: RFC_PING
        print("\n2️⃣  Testing RFC_PING...")
        try:
            conn.call('RFC_PING')
            print("   ✅ RFC_PING successful!")
            results['tests'].append({'test': 'rfc_ping', 'status': 'success'})
        except Exception as e:
            print(f"   ❌ RFC_PING failed: {str(e)}")
            results['tests'].append({'test': 'rfc_ping', 'status': 'failed', 'error': str(e)})
        
        # Test 3: Y_MONITOR_SO
        print("\n3️⃣  Testing Y_MONITOR_SO RFC...")
        try:
            result = conn.call('Y_MONITOR_SO', IV_KUNNR='1000000008')
            records = len(result.get('ET_SO_MONITORING', []))
            print(f"   ✅ Y_MONITOR_SO successful! Received {records} records")
            results['tests'].append({
                'test': 'y_monitor_so',
                'status': 'success',
                'records': records
            })
        except Exception as e:
            print(f"   ⚠️  Y_MONITOR_SO failed: {str(e)}")
            results['tests'].append({
                'test': 'y_monitor_so',
                'status': 'failed',
                'error': str(e)
            })
        
        conn.close()
        results['status'] = 'success'
        
        print("\n" + "="*70)
        print("🎉 CONNECTION TEST PASSED!")
        print("="*70)
        
    except Exception as e:
        print(f"   ❌ Connection FAILED: {str(e)}")
        test_result['status'] = 'failed'
        test_result['error'] = str(e)
        results['status'] = 'failed'
        results['error'] = str(e)
        
        print("\n" + "="*70)
        print("❌ CONNECTION TEST FAILED!")
        print("\n💡 Troubleshooting:")
        print("   1. Check network connectivity: python get_sap_data.py --check-network")
        print("   2. Verify SAP credentials are correct")
        print("   3. Check SAP server is running")
        print("   4. Try from a server in same network as SAP")
        print("="*70)
    
    results['tests'].append(test_result)
    
    print()
    return results

# ============================================================================
# DATA FETCHING FUNCTIONS (same as before)
# ============================================================================

def clean_value(value):
    """Clean SAP value"""
    if value is None:
        return ''
    elif isinstance(value, bytes):
        return value.decode('utf-8').strip()
    elif isinstance(value, str):
        return value.strip()
    return value

def safe_int(value, default=0):
    """Safely convert to integer"""
    try:
        if value is None or value == '':
            return default
        return int(float(str(value)))
    except (ValueError, TypeError):
        return default

def calculate_status(qty_production, qty_warehouse, qty_delivered):
    """Determine status based on quantities"""
    if qty_delivered > 0:
        return 'SHIPPED'
    elif qty_warehouse > 0:
        return 'IN_WAREHOUSE'
    else:
        return 'IN_PRODUCTION'

def get_buyer_code(sap_customer_code):
    """Get Laravel buyer code from SAP customer code"""
    for buyer_code, sap_code in BUYER_MAPPING.items():
        if sap_code == sap_customer_code:
            return buyer_code
    return sap_customer_code.lstrip('0')

def connect_sap():
    """Connect to SAP"""
    if not PYRFC_AVAILABLE:
        print("❌ pyrfc not installed!")
        return None
    
    print("🔌 Connecting to SAP...")
    print(f"   Host: {SAP_CONFIG['ashost']}")
    print(f"   Client: {SAP_CONFIG['client']}")
    print(f"   User: {SAP_CONFIG['user']}")
    
    try:
        conn = Connection(**SAP_CONFIG)
        print("✅ Connected successfully!\n")
        return conn
    except Exception as e:
        print(f"❌ Connection failed: {str(e)}\n")
        return None

def fetch_so_data(sap_customer_code):
    """Fetch SO data from SAP for specific customer"""
    sap_customer_code = sap_customer_code.zfill(10)
    
    print(f"📥 Fetching data for customer: {sap_customer_code}")
    
    conn = connect_sap()
    if not conn:
        return None
    
    try:
        result = conn.call('Y_MONITOR_SO', IV_KUNNR=sap_customer_code)
        sap_data = result.get('ET_SO_MONITORING', [])
        conn.close()
        
        print(f"✅ Received {len(sap_data)} records\n")
        return sap_data
        
    except Exception as e:
        print(f"❌ Error calling RFC: {str(e)}\n")
        if conn:
            conn.close()
        return None

def process_data(sap_data, buyer_code):
    """Process SAP data into structured format"""
    
    if not sap_data:
        return {
            'buyer_code': buyer_code,
            'purchase_orders': [],
            'statistics': {
                'total_pos': 0,
                'total_items': 0,
                'by_status': {
                    'IN_PRODUCTION': 0,
                    'IN_WAREHOUSE': 0,
                    'SHIPPED': 0
                }
            }
        }
    
    po_groups = {}
    
    for row in sap_data:
        po_number = clean_value(row.get('AUBEL', ''))
        item_code = clean_value(row.get('MATNR', ''))
        description = clean_value(row.get('MAKTX', ''))
        customer_po = clean_value(row.get('POMENG', ''))
        
        qty = safe_int(row.get('MENGE', 0))
        qty_production = safe_int(row.get('QTY_PRODUCTION', 0))
        qty_warehouse = safe_int(row.get('QTY_WAREHOUSE', 0))
        qty_delivered = safe_int(row.get('QTY_DELIVERED', 0))
        
        if not po_number:
            continue
        
        if po_number not in po_groups:
            po_groups[po_number] = {
                'po_number': po_number,
                'buyer_code': buyer_code,
                'customer_po': customer_po,
                'items': [],
                'total_qty': 0,
                'total_qty_production': 0,
                'total_qty_warehouse': 0,
                'total_qty_shipped': 0,
            }
        
        po_groups[po_number]['items'].append({
            'item_code': item_code,
            'description': description,
            'qty': qty,
            'qty_in_production': qty_production,
            'qty_in_warehouse': qty_warehouse,
            'qty_shipped': qty_delivered,
        })
        
        po_groups[po_number]['total_qty'] += qty
        po_groups[po_number]['total_qty_production'] += qty_production
        po_groups[po_number]['total_qty_warehouse'] += qty_warehouse
        po_groups[po_number]['total_qty_shipped'] += qty_delivered
    
    purchase_orders = []
    stats = {
        'total_pos': 0,
        'total_items': 0,
        'by_status': {
            'IN_PRODUCTION': 0,
            'IN_WAREHOUSE': 0,
            'SHIPPED': 0
        }
    }
    
    for po_number, po_data in po_groups.items():
        po_data['status'] = calculate_status(
            po_data['total_qty_production'],
            po_data['total_qty_warehouse'],
            po_data['total_qty_shipped']
        )
        
        purchase_orders.append(po_data)
        stats['total_pos'] += 1
        stats['total_items'] += len(po_data['items'])
        stats['by_status'][po_data['status']] += 1
    
    return {
        'buyer_code': buyer_code,
        'purchase_orders': purchase_orders,
        'statistics': stats
    }

def print_summary(data):
    """Print summary of fetched data"""
    buyer_code = data['buyer_code']
    stats = data['statistics']
    pos = data['purchase_orders']
    
    print("="*70)
    print(f"📊 SUMMARY FOR BUYER: {buyer_code}")
    print("="*70)
    print(f"Total POs:        {stats['total_pos']}")
    print(f"Total Items:      {stats['total_items']}")
    print(f"In Production:    {stats['by_status']['IN_PRODUCTION']}")
    print(f"In Warehouse:     {stats['by_status']['IN_WAREHOUSE']}")
    print(f"Shipped:          {stats['by_status']['SHIPPED']}")
    print("="*70)
    
    if pos:
        print("\n📦 FIRST 3 PURCHASE ORDERS:")
        for i, po in enumerate(pos[:3], 1):
            print(f"\n{i}. PO: {po['po_number']}")
            print(f"   Status: {po['status']}")
            print(f"   Total Qty: {po['total_qty']}")
            print(f"   Items: {len(po['items'])}")
            if po['items']:
                desc = po['items'][0]['description'][:50] if po['items'][0]['description'] else 'N/A'
                print(f"   First Item: {po['items'][0]['item_code']} - {desc}")
    
    print("\n")

def save_to_file(data, buyer_code):
    """Save data to JSON file"""
    filename = f"sap_data_{buyer_code}_{datetime.now().strftime('%Y%m%d_%H%M%S')}.json"
    
    output = {
        'timestamp': datetime.now().isoformat(),
        'buyer_code': buyer_code,
        'data': data
    }
    
    with open(filename, 'w') as f:
        json.dump(output, f, indent=2, default=str)
    
    print(f"💾 Data saved to: {filename}")
    return filename

# ============================================================================
# MAIN FUNCTION
# ============================================================================

def main():
    """Main function"""
    parser = argparse.ArgumentParser(
        description='SAP RFC Data Fetcher with Health Check',
        formatter_class=argparse.RawDescriptionHelpFormatter,
        epilog="""
Examples:
  %(prog)s --health                  Show health status
  %(prog)s --check-network           Check network connectivity
  %(prog)s --test-connection         Test SAP RFC connection
  %(prog)s --buyer B0007             Fetch data for CRATE&BARREL
  %(prog)s --all                     Fetch all buyers
  %(prog)s --buyer B0007 --save      Fetch and save to JSON
  %(prog)s --buyer B0007 --quiet     Output JSON only
        """
    )
    
    # Health check options
    parser.add_argument('--health', action='store_true', 
                       help='Run health check')
    parser.add_argument('--check-network', action='store_true',
                       help='Check network connectivity to SAP')
    parser.add_argument('--test-connection', action='store_true',
                       help='Test RFC connection to SAP')
    
    # Data fetch options
    parser.add_argument('--buyer', help='Laravel buyer code (e.g., B0007)')
    parser.add_argument('--sap-code', help='SAP customer code (e.g., 1000000008)')
    parser.add_argument('--all', action='store_true', help='Fetch all buyers')
    parser.add_argument('--save', action='store_true', help='Save to JSON file')
    parser.add_argument('--quiet', action='store_true', help='Minimal output (JSON only)')
    
    args = parser.parse_args()
    
    # Handle health check
    if args.health:
        result = health_check()
        if args.quiet:
            print(json.dumps(result, indent=2))
        return 0
    
    # Handle network check
    if args.check_network:
        result = check_network()
        if args.quiet:
            print(json.dumps(result, indent=2))
        return 0
    
    # Handle connection test
    if args.test_connection:
        result = test_connection()
        if args.quiet:
            print(json.dumps(result, indent=2))
        return 0 if result.get('status') == 'success' else 1
    
    # Data fetching
    if not args.quiet:
        print("\n" + "="*70)
        print("  SAP RFC DATA FETCHER")
        print("="*70 + "\n")
    
    buyers_to_fetch = []
    
    if args.all:
        buyers_to_fetch = list(BUYER_MAPPING.keys())
    elif args.buyer:
        if args.buyer not in BUYER_MAPPING:
            print(f"❌ Error: Buyer code '{args.buyer}' not found")
            print(f"Available: {', '.join(BUYER_MAPPING.keys())}")
            return 1
        buyers_to_fetch = [args.buyer]
    elif args.sap_code:
        buyer_code = get_buyer_code(args.sap_code)
        buyers_to_fetch = [buyer_code]
    else:
        parser.print_help()
        return 1
    
    # Fetch data
    all_results = {}
    
    for buyer_code in buyers_to_fetch:
        sap_code = BUYER_MAPPING.get(buyer_code, buyer_code)
        
        if not args.quiet:
            print(f"🔍 Processing: {buyer_code} (SAP: {sap_code})")
            print(f"   Buyer: {BUYER_NAMES.get(sap_code, 'Unknown')}")
            print()
        
        sap_data = fetch_so_data(sap_code)
        
        if sap_data is not None:
            result = process_data(sap_data, buyer_code)
            all_results[buyer_code] = result
            
            if not args.quiet:
                print_summary(result)
            
            if args.save:
                save_to_file(result, buyer_code)
        
        if not args.quiet:
            print("\n" + "-"*70 + "\n")
    
    # Final summary
    if not args.quiet and len(all_results) > 1:
        print("="*70)
        print("🎯 FINAL SUMMARY")
        print("="*70)
        total_pos = sum(r['statistics']['total_pos'] for r in all_results.values())
        total_items = sum(r['statistics']['total_items'] for r in all_results.values())
        print(f"Buyers Processed: {len(all_results)}")
        print(f"Total POs:        {total_pos}")
        print(f"Total Items:      {total_items}")
        print("="*70 + "\n")
    
    if args.quiet:
        print(json.dumps(all_results, indent=2, default=str))
    
    return 0

if __name__ == '__main__':
    sys.exit(main())