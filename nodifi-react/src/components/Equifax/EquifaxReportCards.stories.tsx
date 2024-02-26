import { LayoutGrid, NavigationCard, NavigationCardProps } from '@/components';
import { EquifaxThemeProvider } from '@/themes';
import { BusinessOutlined, DirectionsCarOutlined, Star } from '@mui/icons-material';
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
      const attrs: NavigationCardProps[] = [
        {
          title: 'Score Seeker',
          type: 'vertical',
          description: 'Small summary report that only returns credit scores.',
          icon: Star,
          chip: {
            label: '$2.37',
          },
        },
        {
          title: 'Equifax Apply',
          type: 'vertical',
          description: 'In depth report of an individuals credit history.',
          icon: DirectionsCarOutlined,
          chip: {
            label: '$7.50',
          },
        },
        {
          title: 'Equifax Commercial Apply',
          type: 'vertical',
          description: 'In depth credit report optimised for commercial customers.',
          icon: BusinessOutlined,
          chip: {
            label: '$7.50',
          },
        },
        {
          title: 'Company File (Current)',
          type: 'vertical',
          description: 'Retrieve detailed company details to understand a company you are working with.',
          disabled: true,
          icon: Star,
          chip: {
            label: 'Coming Soon',
          },
        },
        {
          title: 'Company File (Comprehensive)',
          type: 'vertical',
          description: 'Company File (Current) plus previous places of business and previous key people’s details.',
          disabled: true,
          icon: Star,
          chip: {
            label: 'Coming Soon',
          },
        },
        {
          title: 'PPSR Search',
          type: 'vertical',
          description: 'Retrieve information from the Personal Property Securities Register.',
          disabled: true,
          icon: Star,
          chip: {
            label: 'Coming Soon',
          },
        },
      ];

      return (
        <EquifaxThemeProvider>
          <LayoutGrid columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 6, md: 4 }}>
            {attrs.map((attr) => (
              <NavigationCard
                {...attr}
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
