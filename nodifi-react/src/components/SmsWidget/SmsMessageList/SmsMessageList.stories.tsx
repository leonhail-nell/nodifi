import { SmsMessageList } from '@/components';
import { SMSEnumsSmsStatus } from '@/types/enums';
import type { Meta, StoryObj } from '@storybook/react';

const meta = {
  title: 'Components/Sms Widget/Sms Message List',
  component: SmsMessageList,
  decorators: [],
  tags: ['autodocs', 'blocks'],
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/design/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=29425-518058&t=ohplGdU9AAuzA2lL-0',
    },
  },
} satisfies Meta<typeof SmsMessageList>;

export default meta;

type Story = StoryObj<typeof meta>;

export const EmptyList: Story = {};

export const WithData: Story = {
  args: {
    showLoadMoreButton: true,
    messages: [
      {
        smsSender: 'Nodifi',
        to: 'John Doe',
        messages: [
          {
            id: '1',
            message: 'Hello, how are you?',
            status: SMSEnumsSmsStatus.Delivered,
            deliveredAt: '2024-06-13 05:01:09',
          },
          {
            id: '2',
            message: 'Did you get my last one?',
            status: SMSEnumsSmsStatus.Sending,
            deliveredAt: '2024-06-13 05:11:09',
          },
        ],
      },
      {
        smsSender: 'Nodifi',
        to: '123420344',
        messages: [
          {
            id: '3',
            message: 'I am fine, thank you.',
            status: SMSEnumsSmsStatus.FailedToSend,
            deliveredAt: '2024-06-13 05:12:09',
          },
          {
            id: '4',
            message: 'How are you?',
            status: SMSEnumsSmsStatus.WrongNumber,
            deliveredAt: '2024-06-13 05:13:09',
          },
        ],
      },
    ],
  },
};
