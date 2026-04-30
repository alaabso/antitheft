package com.hargeisa.antitheft_mobile

import android.app.admin.DevicePolicyManager
import android.content.ComponentName
import android.content.Context
import android.content.Intent
import android.content.SharedPreferences
import android.os.Bundle
import io.flutter.embedding.android.FlutterActivity
import io.flutter.embedding.engine.FlutterEngine
import io.flutter.plugin.common.MethodChannel
import com.hargeisa.antitheft_mobile.receivers.AntiTheftAdminReceiver

class MainActivity : FlutterActivity() {
    private val CHANNEL = "com.hargeisa.antitheft/bridge"

    override fun configureFlutterEngine(flutterEngine: FlutterEngine) {
        super.configureFlutterEngine(flutterEngine)

        MethodChannel(flutterEngine.dartExecutor.binaryMessenger, CHANNEL).setMethodCallHandler { call, result ->
            when (call.method) {
                "isDeviceAdminActive" -> {
                    val active = isDeviceAdminActive()
                    result.success(active)
                }
                "requestDeviceAdmin" -> {
                    requestDeviceAdmin()
                    result.success(null)
                }
                "setTrustedNumber" -> {
                    val number = call.argument<String>("number")
                    if (number != null) {
                        saveTrustedNumber(number)
                        result.success(null)
                    } else {
                        result.error("INVALID_ARG", "Number is missing", null)
                    }
                }
                else -> {
                    result.notImplemented()
                }
            }
        }
    }

    private fun isDeviceAdminActive(): Boolean {
        val dpm = getSystemService(Context.DEVICE_POLICY_SERVICE) as DevicePolicyManager
        val componentName = ComponentName(this, AntiTheftAdminReceiver::class.java)
        return dpm.isAdminActive(componentName)
    }

    private fun requestDeviceAdmin() {
        val componentName = ComponentName(this, AntiTheftAdminReceiver::class.java)
        val intent = Intent(DevicePolicyManager.ACTION_ADD_DEVICE_ADMIN).apply {
            putExtra(DevicePolicyManager.EXTRA_DEVICE_ADMIN, componentName)
            putExtra(DevicePolicyManager.EXTRA_ADD_EXPLANATION, "Required to prevent thieves from turning off the device during a lockdown.")
        }
        startActivityForResult(intent, 1)
    }

    private fun saveTrustedNumber(number: String) {
        val prefs: SharedPreferences = getSharedPreferences("AntiTheftPrefs", Context.MODE_PRIVATE)
        prefs.edit().putString("trusted_number", number).apply()
    }
}
