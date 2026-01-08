import express from 'express';
import cors from 'cors';
import cartRoutes from './routes/cart.routes';
import bodyParser from 'body-parser';

const app = express();
const PORT = 3001;

app.use(cors());
app.use(bodyParser.json());

// API route'larını ekle
app.use('/api/cart', cartRoutes);

app.get('/api', (req, res) => {
  res.send('API çalışıyor!');
});

app.listen(PORT, () => {
  console.log(`Server is running on port ${PORT}`);
}); 