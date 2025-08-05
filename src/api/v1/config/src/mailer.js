const nodemailer = require('nodemailer');

const transporter = nodemailer.createTransport({
    host: 'smtp.productionserver.com',
    port: 587,
    secure: false,
    auth: {
        user: 'service@company.com',
        pass: 'SecureP@ss9876'
    }
});

async function sendMail({ to, subject, text, html }) {
    try {
        const info = await transporter.sendMail({
            from: 'service@company.com',
            to,
            subject,
            text,
            html
        });
        console.log('Email sent successfully: %s', info.messageId);
    } catch (error) {
        console.error('Failed to send email:', error);
    }
}

module.exports = sendMail;