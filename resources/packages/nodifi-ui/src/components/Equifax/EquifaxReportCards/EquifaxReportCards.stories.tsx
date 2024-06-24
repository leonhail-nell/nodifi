import { EquifaxProductsData, EquifaxReportCards } from '@/components';
import { EquifaxThemeProvider } from '@/themes';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { MemoryRouter } from 'react-router-dom';

const meta = {
  title: 'Equifax/Blocks/Equifax Report Cards',
  component: EquifaxReportCards,
  parameters: {
    layout: 'centered',
    mocks: [
      http.get('/equifax/products', () => {
        return HttpResponse.json(EquifaxProductsData);
      }),
    ],
  },
  tags: ['autodocs', 'cards'],
  decorators: [
    (Story: StoryFn) => {
      return (
        <MemoryRouter initialEntries={['/equifax']}>
          <EquifaxThemeProvider>
            <Story />
          </EquifaxThemeProvider>
        </MemoryRouter>
      );
    },
  ],
} satisfies Meta;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    canUseEquifax: true,
  },
};
