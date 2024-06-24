import {
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
  WeightedAverageLeaseExpiryForm,
} from '@/components';
import { useWeightedAverageLeaseExpiryForm, useWeightedAverageLeaseExpiryFormExport } from '@/hooks';
import { useMemo } from 'react';
import { FormProvider } from 'react-hook-form';

export const WeightedAverageLeaseExpiry = () => {
  const { methods } = useWeightedAverageLeaseExpiryForm();

  const { getValues, handleSubmit } = methods;

  const { handleExport, isLoading } = useWeightedAverageLeaseExpiryFormExport(getValues, handleSubmit);

  const pageActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Export',
        variant: 'light',
        disabled: getValues('input.name') === '',
        onClick: handleExport,
        loading: isLoading,
      },
    ];
  }, [getValues, handleExport, isLoading]);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Weighted Average Lease Expiry'} actions={pageActions} />
      </PageHeader>
      <PageContent>
        <FormProvider {...methods}>
          <WeightedAverageLeaseExpiryForm />
        </FormProvider>
      </PageContent>
    </PageContainer>
  );
};
