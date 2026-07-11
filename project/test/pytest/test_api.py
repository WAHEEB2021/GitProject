"""
اختبارات الوحدة (Unit/Integration Tests) لواجهة الـ API
تعمل عبر مكتبة requests لإرسال طلبات HTTP حقيقية لسيرفر PHP الشغّال محلياً

لتشغيل الاختبارات:
    1. شغّل سيرفر PHP: php -S localhost:8000 -t frontend/../
    2. من مجلد test/pytest نفّذ: pytest test_api.py -v
"""
import requests
import pytest

BASE_URL = "http://localhost:8000/backend/api"


def test_register_missing_fields():
    """يجب أن يرفض النظام التسجيل بدون بيانات كاملة"""
    response = requests.post(f"{BASE_URL}/register.php", json={"email": "test@test.com"})
    assert response.status_code == 400


def test_register_invalid_email():
    """يجب أن يرفض النظام بريد إلكتروني غير صحيح الصيغة"""
    response = requests.post(f"{BASE_URL}/register.php", json={
        "full_name": "Test User",
        "email": "not-an-email",
        "password": "Test1234"
    })
    assert response.status_code == 400


def test_register_short_password():
    """يجب أن يرفض النظام كلمة مرور أقل من 8 أحرف"""
    response = requests.post(f"{BASE_URL}/register.php", json={
        "full_name": "Test User",
        "email": "shortpass@test.com",
        "password": "123"
    })
    assert response.status_code == 400


def test_login_wrong_credentials():
    """يجب أن يرفض النظام تسجيل الدخول ببيانات خاطئة"""
    response = requests.post(f"{BASE_URL}/login.php", json={
        "email": "notexist@test.com",
        "password": "wrongpass"
    })
    assert response.status_code == 401


def test_login_missing_fields():
    """يجب أن يرفض النظام تسجيل الدخول بدون حقول"""
    response = requests.post(f"{BASE_URL}/login.php", json={})
    assert response.status_code == 400
