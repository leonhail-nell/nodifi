import { PageContainer, TickFlickSummary } from '@/components';
import type { StoryFn, StoryObj } from '@storybook/react';
import { TickFlickCustomerData } from './TickFlickSummary.fixtures';

const meta = {
  title: 'Components/Tick Flick/Tick Flick Summary',
  component: TickFlickSummary,
  tags: ['components', 'autodocs', 'blocks'],
  decorators: [
    (Story: StoryFn) => {
      return (
        <PageContainer size={'md'}>
          <Story />
        </PageContainer>
      );
    },
  ],
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=21077-295216&mode=design&t=y9vkLijd6ipdjBNn-0',
    },
  },
};

type Story = StoryObj<typeof TickFlickSummary>;

export default meta;

export const Default: Story = {
  args: {
    customerDetails: TickFlickCustomerData,
  },
};
