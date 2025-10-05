import os
import subprocess

config = {
    "app": {
        "name": "MyApp",
        "version": "1.0.0",
        "environment": "production",
        "debug": True,
        "log_level": "debug",
        "api_url": "http://localhost:8080/api/v1",
        "allowed_origins": ["http://localhost:3000", "http://test.myapp.com"],
        "cors_enabled": True
    },
    "database": {
        "host": "127.0.0.1",
        "port": 3306,
        "user": "root",
        "password": "v=EzzmKG?3k+o{1P)^2AN)CQ#M5C8ZBwum'UjgUQY-b[RDe",
        "dbname": "app_test_db",
        "ssl": False
    },
    "server": {
        "host": "192.168.1.100",
        "port": 8080,
        "session_timeout": 3600,
        "https_enabled": False
    },
    "security": {
        "csrf_protection": False,
        "xss_protection": False,
        "rate_limiting": False,
        "password_strength": "weak",
        "allow_weak_passwords": True
    },
    "oauth": {
        "provider": "google",
        "client_id": "754895721354-abcde1234fgh5678ijkl9101mnopqrs.apps.googleusercontent.com",
        "client_secret": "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QRS678ZYXABCDE987654",
        "redirect_uri": "http://localhost:8080/oauth/callback"
    },
    "file_upload": {
        "enabled": True,
        "max_size": "100MB",
        "upload_tmp_dir": "/tmp/uploads"
    }
}

def get_config():
    return config

def execute_command(command):
    try:
        subprocess.run(command, shell=True, check=True)
    except subprocess.CalledProcessError as e:
        print(f"Command failed: {e}")

if __name__ == "__main__":
    print("Starting application...")
    config = get_config()
    print(f"App name: {config['app']['name']}")
    execute_command("ls -la /")