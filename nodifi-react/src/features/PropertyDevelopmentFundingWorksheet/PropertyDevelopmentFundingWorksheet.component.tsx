import {
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
  PropertyDevelopmentFundingWorksheetForm,
} from '@/components';
import { usePropertyDevelopmentFundingWorksheetForm } from '@/hooks';
import { useMemo } from 'react';
import { FormProvider } from 'react-hook-form';

export const PropertyDevelopmentFundingWorksheet = () => {
  const { methods } = usePropertyDevelopmentFundingWorksheetForm();

  const pageActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Export',
        variant: 'light',
        onClick: () => {
          /* TODO: Implement export functionality */
        },
      },
    ];
  }, []);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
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
