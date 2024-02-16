import { zodResolver } from '@hookform/resolvers/zod';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { FormProvider, useForm } from 'react-hook-form';
import { QuestionnaireBlock } from './QuestionnaireBlock.component';
import { QuestionnaireBlockSchemaType, questionnaireBlockSchema } from './QuestionnaireBlock.schema';

const meta = {
  title: 'Components/Blocks/Commercial Lending/Enquiry/Questionnaire Block',
  component: QuestionnaireBlock,
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<QuestionnaireBlockSchemaType, QuestionnaireBlockSchemaType>({
        defaultValues: {},
        resolver: zodResolver(questionnaireBlockSchema),
        mode: 'onBlur',
      });
      return (
        <FormProvider {...methods}>
          <Story />
        </FormProvider>
      );
    },
  ],
  tags: ['autodocs', 'commercial-lending', 'blocks'],
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=3992-263206&mode=dev',
    },
  },
} satisfies Meta<typeof QuestionnaireBlock>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {},
};
