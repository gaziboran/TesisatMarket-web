import { PrismaClient } from '@prisma/client';
import { Request, Response } from 'express';
const prisma = new PrismaClient();

interface ProductInput {
  productId: number;
  quantity: number;
  price: number;
}

export async function createOrder(req: Request, res: Response) {
  try {
    const { userId, products, address } = req.body as {
      userId: number;
      products: ProductInput[];
      address: string;
    };
    const total = products.reduce((sum: number, item: ProductInput) => sum + item.price * item.quantity, 0);
    const now = new Date();

    const order = await prisma.order.create({
      data: {
        userId,
        status: 'pending',
        total,
        address,
        items: {
          create: products.map((product: ProductInput) => ({
            productId: product.productId,
            quantity: product.quantity,
            price: product.price,
            createdAt: now,
            updatedAt: now,
          }))
        }
      },
      include: {
        items: true,
      }
    });

    res.json(order);
  } catch (error) {
    console.error(error);
    res.status(500).json({ message: 'Sipariş oluşturulurken bir hata oluştu' });
  }
} 