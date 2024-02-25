import { EquifaxReportIndex } from '@/components';
import { EquifaxThemeProvider } from '@/themes';
import type { Meta, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { equifaxReport } from './EquifaxReportIndex.fixture';

const meta = {
  title: 'Equifax/Equifax Reports',
  tags: ['autodocs', 'blocks'],
  decorators: [
    () => {
      return (
        <EquifaxThemeProvider>
          <EquifaxReportIndex />
        </EquifaxThemeProvider>
      );
    },
  ],
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=15482-283872&mode=design&t=1NmoRHexswBLBUn9-0',
    },
  },
} satisfies Meta;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {},
  parameters: {
    mocks: [
      http.get('/equifax-report', () => {
        return HttpResponse.json(equifaxReport);
      }),
    ],
  },
};
