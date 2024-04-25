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
  const { methods, handleExport } = usePropertyDevelopmentFundingWorksheetForm();
  const {
    getValues,
    formState: { errors },
  } = methods;

  const pageActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Export',
        variant: 'light',
        disabled: Object.keys(errors).length > 0 || getValues('input.calculatorName') === '',
        onClick: handleExport,
      },
    ];
  }, [getValues, errors, handleExport]);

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
