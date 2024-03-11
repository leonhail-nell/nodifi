import { LayoutGrid, NavigationCard } from '@/components';
import { EquifaxReportTypeMap } from '@/constants';
import { EquifaxThemeProvider } from '@/themes';
import type { Meta, StoryObj } from '@storybook/react';

const meta = {
  title: 'Equifax/Equifax Report Cards',
  component: NavigationCard,
  parameters: {
    layout: 'centered',
  },
  tags: ['autodocs', 'cards'],
  decorators: [
    () => {
      return (
        <EquifaxThemeProvider>
          <LayoutGrid columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 6, md: 4 }}>
            {EquifaxReportTypeMap.map((report) => (
              <NavigationCard
                {...report}
                sx={{
                  height: '100%',
                }}
              />
            ))}
          </LayoutGrid>
        </EquifaxThemeProvider>
      );
    },
  ],
} satisfies Meta;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    title: '',
  },
};
