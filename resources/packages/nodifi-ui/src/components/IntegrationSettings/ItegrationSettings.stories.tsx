import { IntegrationSettings, PageContainer } from '@/components';
import { IntegrationSettingSchemaType, integrationSettingSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import type { Meta, StoryObj } from '@storybook/react';
import { StoryFn } from '@storybook/react';
import { FormProvider, useForm } from 'react-hook-form';
import { ConnectorTypeData } from './IntegrationSettings.fixtures';

const meta = {
  title: 'Components/Integration Settings/Integration Settings',
  component: IntegrationSettings,
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<IntegrationSettingSchemaType>({
        resolver: zodResolver(integrationSettingSchema),
        defaultValues: {},
        mode: 'onChange',
      });
      return (
        <FormProvider {...methods}>
          <PageContainer size="sm">
            <Story />
          </PageContainer>
        </FormProvider>
      );
    },
  ],
  tags: ['autodocs', 'blocks'],
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=22346-276251&mode=design&t=CS2i7QN5fN4jclGL-0',
    },
  },
} satisfies Meta<typeof IntegrationSettings>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    connectorType: ConnectorTypeData,
    isLender: true,
  },
};
