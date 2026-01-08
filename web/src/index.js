"use strict";
var __importDefault = (this && this.__importDefault) || function (mod) {
    return (mod && mod.__esModule) ? mod : { "default": mod };
};
Object.defineProperty(exports, "__esModule", { value: true });
const express_1 = __importDefault(require("express"));
const cors_1 = __importDefault(require("cors"));
const cart_routes_1 = __importDefault(require("./routes/cart.routes"));
const body_parser_1 = __importDefault(require("body-parser"));
const app = (0, express_1.default)();
const PORT = 3001;
app.use((0, cors_1.default)());
app.use(body_parser_1.default.json());
// API route'larını ekle
app.use('/api/cart', cart_routes_1.default);
app.get('/api', (req, res) => {
    res.send('API çalışıyor!');
});
app.listen(PORT, () => {
    console.log(`Server is running on port ${PORT}`);
});
