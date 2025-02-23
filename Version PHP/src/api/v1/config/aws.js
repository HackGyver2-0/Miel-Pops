const AWS = require('aws-sdk');
require('dotenv').config(); // Pour charger les variables d'environnement depuis un fichier .env si nécessaire

// Les identifiants sont récupérés depuis les variables d'environnement
const AWS_ACCESS_KEY_ID = process.env.AWS_ACCESS_KEY_ID;
const AWS_SECRET_ACCESS_KEY = process.env.AWS_SECRET_ACCESS_KEY;
const AWS_REGION = process.env.AWS_REGION || 'us-west-2'; // Par défaut, 'us-west-2' si non défini

// Création des clients AWS avec des identifiants récupérés dynamiquement
const s3 = new AWS.S3({
  accessKeyId: AWS_ACCESS_KEY_ID,
  secretAccessKey: AWS_SECRET_ACCESS_KEY,
  region: AWS_REGION
});

const dynamoDB = new AWS.DynamoDB.DocumentClient({
  accessKeyId: AWS_ACCESS_KEY_ID,
  secretAccessKey: AWS_SECRET_ACCESS_KEY,
  region: AWS_REGION
});

const lambda = new AWS.Lambda({
  accessKeyId: AWS_ACCESS_KEY_ID,
  secretAccessKey: AWS_SECRET_ACCESS_KEY,
  region: AWS_REGION
});

const BUCKET_NAME = process.env.BUCKET_NAME; // Le nom du bucket est également dans une variable d'environnement
const TABLE_NAME = process.env.TABLE_NAME;   // Le nom de la table DynamoDB est dans une variable d'environnement

async function uploadFileToS3(fileName, fileContent) {
  const params = {
    Bucket: BUCKET_NAME,
    Key: fileName,
    Body: fileContent,
    ContentType: 'application/octet-stream'
  };

  try {
    const result = await s3.putObject(params).promise();
    return result;
  } catch (error) {
    throw new Error(`Error uploading file to S3: ${error.message}`);
  }
}

async function getItemFromDynamoDB(key) {
  const params = {
    TableName: TABLE_NAME,
    Key: {
      id: key
    }
  };

  try {
    const result = await dynamoDB.get(params).promise();
    return result.Item;
  } catch (error) {
    throw new Error(`Error fetching item from DynamoDB: ${error.message}`);
  }
}

async function invokeLambdaFunction(functionName, payload) {
  const params = {
    FunctionName: functionName,
    Payload: JSON.stringify(payload)
  };

  try {
    const result = await lambda.invoke(params).promise();
    return JSON.parse(result.Payload);
  } catch (error) {
    throw new Error(`Error invoking Lambda function: ${error.message}`);
  }
}

module.exports = {
  uploadFileToS3,
  getItemFromDynamoDB,
  invokeLambdaFunction
};