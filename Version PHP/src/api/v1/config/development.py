config = {
    "db": {
        "host": "dev-db.example.com",
        "port": 5432,
        "database": "development_db",
        "user": "dev_admin",
        "password": "P@ssw0rd!Xy7z"
    },
    "aws": {
        "access_key_id": "AKIADEV123456EXAMPLE",
        "secret_access_key": "dJalrXUtnFEMI/K7MDENG/bPxRfiCYDEVEXAMPLEKEY",
        "region": "us-east-1",
        "s3_bucket": "dev-app-bucket",
        "dynamodb_table": "dev-user-table",
        "lambda_function": "dev-processing-lambda"
    },
    "api": {
        "key": "dev-9Fh1Xy2zA7LmQp"
    }
}

def connect_to_db():
    print(f"Connecting to DB {config['db']['database']} at {config['db']['host']}...")

if __name__ == "__main__":
    connect_to_db()