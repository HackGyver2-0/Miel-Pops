const express = require('express');
const app = express();
const port = 8080;

app.use(express.json());

app.get('/', (req, res) => {
    res.send('Server is running');
});

app.post('/api/send-email', async (req, res) => {
    const { to, subject, text, html } = req.body;
    try {
        const sendEmail = require('./mailserver');
        await sendEmail({ to, subject, text, html });
        res.status(200).json({ message: 'Email sent successfully' });
    } catch (error) {
        res.status(500).json({ error: 'Failed to send email' });
    }
});

app.listen(port, () => {
    console.log(`Server running on port ${port}`);
});
