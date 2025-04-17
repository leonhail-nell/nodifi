import {
  NavigationBack,
  NodifiIntegrations,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
  useEmbed,
  useWeightedAverageLeaseExpiryForm,
  useWeightedAverageLeaseExpiryFormExport,
  WeightedAverageLeaseExpiryForm,
} from '@nodifi/ui';
import { useMemo } from 'react';
import { FormProvider, useWatch } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

export const WeightedAverageLeaseExpiry = () => {
  const { methods } = useWeightedAverageLeaseExpiryForm();
  const { isContext } = useEmbed();
  const navigate = useNavigate();

  const { handleSubmit } = methods;

  const name = useWatch({
    control: methods.control,
    name: 'input.name',
  });

  const { handleExport, isLoading } = useWeightedAverageLeaseExpiryFormExport(handleSubmit);

  const pageActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Export',
        variant: 'light',
        disabled: name === '',
        onClick: handleExport,
        loading: isLoading,
      },
    ];
  }, [name, handleExport, isLoading]);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack
          label="Tools"
          buttonProps={{ onClick: () => navigate('/tools') }}
          hide={!isContext(NodifiIntegrations.mycrm)}
        />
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
