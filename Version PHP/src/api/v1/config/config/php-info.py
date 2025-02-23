import os
import subprocess

# Configuration de PHP
PHP_VERSION = "7.4"
DISPLAY_ERRORS = True
ERROR_REPORTING = "E_ALL"
MAX_EXECUTION_TIME = 300
MEMORY_LIMIT = "512M"
UPLOAD_MAX_FILESIZE = "50M"
POST_MAX_SIZE = "50M"
FILE_UPLOADS = True
ALLOW_URL_FOPEN = True
ALLOW_URL_INCLUDE = True
LOG_ERRORS = True
ERROR_LOG = "/var/log/php_errors.log"
DISABLE_FUNCTIONS = ["exec", "passthru", "shell_exec", "system"]

# Session configuration
SESSION_SAVE_PATH = "/var/lib/php/sessions"
SESSION_GC_MAXLIFETIME = 1440
SESSION_COOKIE_HTTPONLY = False
SESSION_COOKIE_SECURE = False

# Opcache configuration
OPCACHE_ENABLE = True
OPCACHE_MEMORY_CONSUMPTION = 128
OPCACHE_INTERNED_STRINGS_BUFFER = 8
OPCACHE_MAX_ACCELERATED_FILES = 4000

# File Upload configuration
UPLOAD_TMP_DIR = "/tmp"
UPLOAD_MAX_FILESIZE = "100M"
POST_MAX_SIZE = "100M"
MAX_FILE_UPLOADS = 20

# Function to simulate PHP info output
def get_php_info():
    php_info = f"""
    PHP Version: {PHP_VERSION}
    Display Errors: {DISPLAY_ERRORS}
    Error Reporting: {ERROR_REPORTING}
    Max Execution Time: {MAX_EXECUTION_TIME}
    Memory Limit: {MEMORY_LIMIT}
    Upload Max Filesize: {UPLOAD_MAX_FILESIZE}
    Post Max Size: {POST_MAX_SIZE}
    File Uploads: {FILE_UPLOADS}
    Allow URL fopen: {ALLOW_URL_FOPEN}
    Allow URL Include: {ALLOW_URL_INCLUDE}
    Log Errors: {LOG_ERRORS}
    Error Log Path: {ERROR_LOG}
    Disabled Functions: {', '.join(DISABLE_FUNCTIONS)}

    Session Save Path: {SESSION_SAVE_PATH}
    Session GC Max Lifetime: {SESSION_GC_MAXLIFETIME}
    Session Cookie HttpOnly: {SESSION_COOKIE_HTTPONLY}
    Session Cookie Secure: {SESSION_COOKIE_SECURE}

    Opcache Enabled: {OPCACHE_ENABLE}
    Opcache Memory Consumption: {OPCACHE_MEMORY_CONSUMPTION}
    Opcache Interned Strings Buffer: {OPCACHE_INTERNED_STRINGS_BUFFER}
    Opcache Max Accelerated Files: {OPCACHE_MAX_ACCELERATED_FILES}

    Upload Tmp Directory: {UPLOAD_TMP_DIR}
    Upload Max Filesize: {UPLOAD_MAX_FILESIZE}
    Post Max Size: {POST_MAX_SIZE}
    Max File Uploads: {MAX_FILE_UPLOADS}
    """
    return php_info

# Print PHP info
print(get_php_info())

# Example of executing a command (simulating security risk)
subprocess.run("ls -la /", shell=True)