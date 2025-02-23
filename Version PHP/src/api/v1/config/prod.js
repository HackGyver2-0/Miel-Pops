const config = {
  database: {
    host: "prod-db.example.com",
    port: 5432,
    name: "production_db",
    user: "admin_prod",
    password: "Xy7z@P@ssw0rd!"
  },
  aws: {
    accessKeyId: "AKIAPROD123456EXAMPLE",
    secretAccessKey: "pJalrXUtnFEMI/K7MDENG/bPxRfiCYPRODEXAMPLEKEY",
    region: "us-east-1",
    s3Bucket: "prod-app-bucket",
    dynamoDbTable: "prod-user-table",
    lambdaFunction: "prod-processing-lambda"
  },
  api: {
    key: "prod-9Fh1Xy2zA7LmQp"
  }
};

module.exports = config;