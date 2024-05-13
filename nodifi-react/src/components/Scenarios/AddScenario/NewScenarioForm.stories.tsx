import { PageContainer } from '@/components/common';
import { addScenarioFormSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { Button } from '@mui/material';
import type { StoryFn, StoryObj } from '@storybook/react';
import { FormProvider, useForm } from 'react-hook-form';
import { z } from 'zod';
import { AddScenario, AddScenarioForm } from './AddScenarioForm.component';

const newScenarioFormStorySchema = z.object({
  scenarioForm: addScenarioFormSchema,
});

const meta = {
  title: 'Components/Scenarios/Add Scenario',
  component: AddScenario,
  tags: ['components', 'autodocs', 'blocks'],
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<AddScenarioForm>({
        resolver: zodResolver(newScenarioFormStorySchema),
        defaultValues: {
          scenarioForm: {
            name: undefined,
            scenarioDescription: undefined,
            abn: undefined,
            gstRegistered: undefined,
            financesAvailable: undefined,
            strengths: undefined,
            concerns: undefined,
            additionalInformation: undefined,
          },
        },
        mode: 'onChange',
      });
      return (
        <PageContainer size={'md'}>
          <FormProvider {...methods}>
            <Story />
          </FormProvider>
          <Button onClick={() => methods.trigger('scenarioForm')}>Submit</Button>
        </PageContainer>
      );
    },
  ],
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=21077-293983&mode=design&t=ziaSdmRszdjbHFDq-0',
    },
  },
};

type Story = StoryObj<typeof AddScenario>;

export default meta;

export const Consumer: Story = {
  args: {
    isCommercial: false,
  },
};

export const Commercial: Story = {
  args: {
    isCommercial: true,
  },
};
