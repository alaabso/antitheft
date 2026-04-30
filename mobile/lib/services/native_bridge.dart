import 'package:flutter/services.dart';

class NativeBridge {
  static const MethodChannel _channel = MethodChannel('com.hargeisa.antitheft/bridge');

  static void initialize() {
    _channel.setMethodCallHandler((call) async {
      switch (call.method) {
        case 'onStolenEvent':
          // Update local state to immediately show stolen screen if app is running
          break;
        default:
          print('Unknown method called from native: ${call.method}');
      }
    });
  }

  static Future<bool> isDeviceAdminActive() async {
    try {
      final bool result = await _channel.invokeMethod('isDeviceAdminActive');
      return result;
    } on PlatformException catch (e) {
      print("Failed to check admin status: '${e.message}'.");
      return false;
    }
  }

  static Future<void> requestDeviceAdmin() async {
    try {
      await _channel.invokeMethod('requestDeviceAdmin');
    } on PlatformException catch (e) {
      print("Failed to request admin: '${e.message}'.");
    }
  }

  static Future<void> setTrustedNumber(String number) async {
    try {
      await _channel.invokeMethod('setTrustedNumber', {'number': number});
    } on PlatformException catch (e) {
      print("Failed to save trusted number in native: '${e.message}'.");
    }
  }
}
