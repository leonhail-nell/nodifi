import { useMemo } from 'react';
import { FormProvider, useWatch } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';
import {
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
  WeightedAverageLeaseExpiryForm,
} from '../components';
import { useCurrentUser, useWeightedAverageLeaseExpiryForm, useWeightedAverageLeaseExpiryFormExport } from '../hooks';

export const WeightedAverageLeaseExpiry = () => {
  const { methods } = useWeightedAverageLeaseExpiryForm();
  const { isNodifiCRM } = useCurrentUser();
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
        <NavigationBack label="Tools" buttonProps={{ onClick: () => navigate('/tools') }} hide={isNodifiCRM} />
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
export default WeightedAverageLeaseExpiry;
