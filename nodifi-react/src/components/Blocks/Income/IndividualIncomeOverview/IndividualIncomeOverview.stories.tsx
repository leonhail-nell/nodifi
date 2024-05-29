import { IndividualIncomeOverview } from '@/components';
import { IndividualIncomeOverviewFormSchemaType, individualIncomeOverviewFormSchema } from '@/schemas';
import { NodifiEnumKindsIncome, NodifiEnumValuesIncomeSituation } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { Meta, StoryFn, StoryObj } from '@storybook/react';
import { FormProvider, useForm } from 'react-hook-form';

const meta = {
  title: 'Components/Blocks/Income/Individual Income Overview',
  component: IndividualIncomeOverview,
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<IndividualIncomeOverviewFormSchemaType>({
        resolver: zodResolver(individualIncomeOverviewFormSchema),
        defaultValues: {
          individualIncome: {
            startDate: null,
            endDate: null,
            onProbation: null,
            employmentStatus: null,
            jobTitle: '',
          },
        },
        mode: 'onBlur',
      });
      return (
        <FormProvider {...methods}>
          <Story />
        </FormProvider>
      );
    },
  ],
  argTypes: {
    situation: {
      options: [NodifiEnumValuesIncomeSituation.Current, NodifiEnumValuesIncomeSituation.Previous],
      control: {
        type: 'select',
      },
    },
    kind: {
      options: Object.values(NodifiEnumKindsIncome),
      control: {
        type: 'select',
        labels: {
          ['12-1']: 'Income',
          ['12-2']: 'Centrelink',
          ['12-3']: 'AgePension',
          ['12-4']: 'CarerAllowance',
          ['12-5']: 'ChildCareBenefit',
          ['12-6']: 'DefenceServicePension',
          ['12-7']: 'DisabilitySupportPension',
          ['12-8']: 'FamilyAllowance',
          ['12-9']: 'FamilyTaxBenefit',
          ['12-10']: 'Newstart',
          ['12-11']: 'OtherBenefits',
          ['12-12']: 'ParentingPayments',
          ['12-13']: 'WidowsAllowance',
          ['12-14']: 'YouthAllowance',
          ['12-15']: 'ChildSupport',
          ['12-16']: 'CompanyDirector',
          ['12-17']: 'InvestmentIncome',
          ['12-18']: 'Dividends',
          ['12-19']: 'OtherInvestment',
          ['12-20']: 'PrivatePension',
          ['12-21']: 'RentalIncome',
          ['12-22']: 'Superannuation',
          ['12-23']: 'NoIncome',
          ['12-26']: 'OtherIncome',
          ['12-25']: 'IncomeProtectionPayment',
          ['12-27']: 'WorkersCompensation',
          ['12-28']: 'PAYGEmployment',
          ['12-29']: 'SelfEmployed',
          ['12-30']: 'BusinessIncome',
        },
      },
    },
  },
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/design/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=4679-63382&m=dev',
    },
  },
  tags: ['forms', 'autodocs'],
} satisfies Meta<typeof IndividualIncomeOverview>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default = {
  args: {
    kind: '12-23',
    situation: NodifiEnumValuesIncomeSituation.Previous,
  },
} satisfies Story;
