import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { MemoryRouter } from 'react-router-dom';
import { EquifaxReportError } from './EquifaxReportError.component';

const meta = {
  component: EquifaxReportError,
  title: 'Equifax/Blocks/Equifax Report Error',
  tags: ['autodocs', 'blocks'],
  decorators: [
    (Story: StoryFn) => {
      return (
        <MemoryRouter initialEntries={['/equifax']}>
          <Story />
        </MemoryRouter>
      );
    },
  ],
  parameters: {
    layout: 'fullHeight',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=13994-9762&mode=design&t=vp84TwcMrYE0YgpP-0',
    },
  },
} satisfies Meta<typeof EquifaxReportError>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    title: 'No Report Returned.',
    message: "A file was not found for the details requested. Please check John Smith's details and try again.",
    code: 400,
  },
};
