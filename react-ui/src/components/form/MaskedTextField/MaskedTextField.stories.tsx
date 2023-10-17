import { withNodifiTheme } from '@/utils/common/withNodifiTheme';
import type { Meta, StoryObj } from '@storybook/react';
import { MaskedTextField } from './';

const meta = {
  title: 'Components/Form/Masked Text Field',
  component: MaskedTextField,
  parameters: {
    layout: 'centered',
  },
  decorators: [withNodifiTheme],
  tags: ['autodocs', 'form'],
} satisfies Meta<typeof MaskedTextField>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {};

export const TimeMask: Story = {
  args: {
    maskOptions: { mask: [/\d/, /\d/, ':', /\d/, /\d/] },
  },
};

export const YearMask: Story = {
  args: {
    maskOptions: { mask: [/\d/, /\d/, /\d/, /\d/] },
  },
};

export const ABNMask: Story = {
  args: {
    maskOptions: { mask: [/\d/, /\d/, ' ', /\d/, /\d/, /\d/, ' ', /\d/, /\d/, /\d/, ' ', /\d/, /\d/, /\d/] },
  },
};
