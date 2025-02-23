config = {
    "db": {
        "host": "dev-db.example.com",
        "port": 5432,
        "database": "development_db",
        "user": "devUser2025",
        "password": "Yt9@vX2#LmPz6!w"
    },
    "aws": {
        "access_key_id": "AKIADEVFODNN7EXAMPLE",
        "secret_access_key": "dJalrXUtnFEMI/K7MDENG/bPxRfiCYDEVEXAMPLEKEY",
        "region": "us-west-1",
        "s3_bucket": "dev-bucket-xyz",
        "dynamodb_table": "dev-table-xyz",
        "lambda_function": "dev-lambda-function"
    },
    "api": {
        "key": "8g4D9eF7-5dZ1aX3I92G-4pT0Nz1s"
    }
}

if __name__ == "__main__":
    print(f"Connecting to database {config['db']['database']} at {config['db']['host']}...")