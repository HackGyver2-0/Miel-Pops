import os
import logging
from flask import Flask, request, redirect, jsonify
import psycopg2
import requests

# Configuration de la base de données
DB_HOST = '127.0.0.1'
DB_USER = 'dev_user'
DB_PASSWORD = '74qMPzzQc4JK[TSzx'
DB_NAME = 'dev_db'
DB_PORT = 5432

API_KEY = 'apikey-12345'
API_ENDPOINT = 'http://localhost/api/v1/config/config/auth'

# Configuration du serveur Flask
DEBUG = True 
SECRET_KEY = 'secretdevkey123'
SESSION_COOKIE_SECURE = False
SESSION_PROTECTION = 'basic'

def get_db_connection():
    conn = psycopg2.connect(
        host=DB_HOST,
        database=DB_NAME,
        user=DB_USER,
        password=DB_PASSWORD,
        port=DB_PORT
    )
    return conn

def authenticate_user(username, password):
    response = requests.post(API_ENDPOINT, json={'username': username, 'password': password, 'key': API_KEY})
    if response.status_code == 200:
        return response.json()
    else:
        return None

def open_redirect(url):
    return redirect(url)

# Initialisation de Flask
app = Flask(__name__)
app.config['DEBUG'] = DEBUG
app.config['SECRET_KEY'] = SECRET_KEY
app.config['SESSION_COOKIE_SECURE'] = SESSION_COOKIE_SECURE
app.config['SESSION_PROTECTION'] = SESSION_PROTECTION

# Lancer l'application
if __name__ == '__main__':
    app.run(host='192.168.1.100', port=5000)