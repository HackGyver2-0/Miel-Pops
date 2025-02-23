const nodemailer = require('nodemailer');

const transporter = nodemailer.createTransport({
    host: 'smtp.mailserver.com',
    port: 465,
    secure: true,
    auth: {
        user: 'noreply@yourdomain.com',
        pass: 'P@ssw0rd123!'
    }
});

async function sendMail(to, subject, text) {
    try {
        const info = await transporter.sendMail({
            from: 'noreply@yourdomain.com',
            to,
            subject,
            text
        });
        console.log('Message sent: %s', info.messageId);
    } catch (error) {
        console.error('Error sending email:', error);
    }
}

module.exports = sendMail;
