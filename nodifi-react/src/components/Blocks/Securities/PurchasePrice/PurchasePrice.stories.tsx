import { zodResolver } from '@hookform/resolvers/zod';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { FormProvider, useForm } from 'react-hook-form';
import z from 'zod';
import { PurchasePrice } from './PurchasePrice.component';
import { purchasePriceSchema } from './PurchasePrice.schema';

const purchasePriceStorySchema = z.object({
  purchasePrice: purchasePriceSchema,
});

const meta = {
  title: 'Components/Blocks/Securities/Purchase Price',
  component: PurchasePrice,
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<PurchasePrice>({
        resolver: zodResolver(purchasePriceStorySchema),
        defaultValues: {
          purchasePrice: {
            purchasePrice: '',
            cashDeposit: '',
            tradeInAmount: '',
            tradeInDescription: '',
            payoutAmount: '',
            payoutTo: '',
          },
        },
        mode: 'onBlur',
      });
      return (
        <FormProvider {...methods}>
          <Story />
        </FormProvider>
      );
    },
  ],
  tags: ['autodocs', 'blocks'],
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=1816%3A189318',
    },
  },
} satisfies Meta<typeof PurchasePrice>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {};
