import {
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
  PropertyDevelopmentFundingWorksheetForm,
  PropertyDevelopmentFundingWorksheetSchemaType,
  propertyDevelopmentFundingWorksheetFormSchema,
} from '@/components';
import { zodResolver } from '@hookform/resolvers/zod';
import { useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';

export const PropertyDevelopmentFundingWorksheet = () => {
  const methods = useForm<PropertyDevelopmentFundingWorksheetSchemaType>({
    resolver: zodResolver(propertyDevelopmentFundingWorksheetFormSchema),
    defaultValues: {
      businessId: '',
      calculatorName: '',
      description: '',
      address: '',
      properties: [{ typeOfProperty: '', units: '', unitValue: '' }],
      developmentCosts: {
        acquisition: {
          landValuation: {
            totalCost: '0',
            contributions: '0',
          },
          acquisitionCosts: {
            totalCost: '0',
            contributions: '0',
          },
          approvalCosts: {
            totalCost: '0',
            contributions: '0',
          },
          otherCosts: {
            totalCost: '0',
            contributions: '0',
          },
        },
        development: {
          constructionCosts: {
            totalCost: '0',
            contributions: '0',
          },
          contingency: {
            totalCost: '0',
            contributions: '0',
          },
          councilFees: {
            totalCost: '0',
            contributions: '0',
          },
          statutoryCosts: {
            totalCost: '0',
            contributions: '0',
          },
          consultants: {
            totalCost: '0',
            contributions: '0',
          },
          strataCosts: {
            totalCost: '0',
            contributions: '0',
          },
          managementFees: {
            totalCost: '0',
            contributions: '0',
          },
          marketing: {
            totalCost: '0',
            contributions: '0',
          },
          sellingCosts: {
            totalCost: '0',
            contributions: '0',
          },
          financingCosts: {
            totalCost: '0',
            contributions: '0',
          },
          openSpaceFees: {
            totalCost: '0',
            contributions: '0',
          },
        },
        gst: {
          totalCost: '0',
          contributions: '0',
        },
        capitalisedInterest: {
          totalCost: '0',
          contributions: '0',
        },
      },
      sellingPercentage: '0',
      totalPresales: '0',
    },
    mode: 'onChange',
  });

  const {
    getValues,
    formState: { errors },
  } = methods;

  const pageActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Export',
        variant: 'light',
        disabled: Object.keys(errors).length > 0 || getValues('calculatorName') === '',
        onClick: () => {
          /* TODO: Implement export functionality */
        },
      },
    ];
  }, [getValues, errors]);

  return (
    <PageContainer size={'lg'}>
      <PageHeader>
        <PageTitle title={'Property Development Funding Worksheet'} actions={pageActions} />
      </PageHeader>
      <PageContent>
        <FormProvider {...methods}>
          <PropertyDevelopmentFundingWorksheetForm />
        </FormProvider>
      </PageContent>
    </PageContainer>
  );
};
