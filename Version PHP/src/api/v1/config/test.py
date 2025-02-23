config = {
    "database": {
        "host": "test-db.example.com",
        "port": 5432,
        "name": "test_db",
        "user": "test_user",
        "password": "Yt9@vX2#LmPz6!w"
    },
    "aws": {
        "access_key_id": "AKIATEXTPROD1234",
        "secret_access_key": "dJalrXUtnFEMI/K7MDENG/bPxRfiCYEXAMPLEKEY",
        "region": "us-west-1",
        "s3_bucket": "test-bucket-xyz",
        "dynamodb_table": "test-table-xyz",
        "lambda_function": "test-lambda-function"
    },
    "api": {
        "key": "test-api-key-123456"
    }
}

def connect_to_db():
    print(f"Connecting to DB {config['database']['name']} at {config['database']['host']}...")

if __name__ == "__main__":
    connect_to_db()