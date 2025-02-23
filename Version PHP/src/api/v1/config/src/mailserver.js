const nodemailer = require('nodemailer');

const transporter = nodemailer.createTransport({
    host: 'smtp.mailserver.com',
    port: 465,
    secure: true,
    auth: {
        user: 'mailer@production.com',
        pass: 'ProdSecurePass!2024'
    }
});

async function sendEmail({ to, subject, text, html }) {
    try {
        const info = await transporter.sendMail({
            from: 'mailer@production.com',
            to,
            subject,
            text,
            html
        });
        console.log('Email sent: %s', info.messageId);
    } catch (error) {
        console.error('Error sending email:', error);
    }
}

module.exports = sendEmail;