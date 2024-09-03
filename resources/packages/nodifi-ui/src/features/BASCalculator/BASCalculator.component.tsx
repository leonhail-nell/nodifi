import {
  BASCalculatorForm,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
} from '@/components';
import { NodifiIntegrations } from '@/constants';
import { useBusinessActivityStatementForm, useBusinessActivityStatementFormExport, useEmbed } from '@/hooks';
import { useMemo } from 'react';
import { FormProvider } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

export const BASCalculator = () => {
  const { methods, getValues } = useBusinessActivityStatementForm();
  const { isContext } = useEmbed();
  const navigate = useNavigate();
  const { handleExport, isLoading } = useBusinessActivityStatementFormExport(getValues);

  const pageTitleActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Export',
        onClick: handleExport,
        variant: 'light',
        disabled: getValues('input.name') === '',
        loading: isLoading,
      },
    ];
  }, [handleExport, getValues, isLoading]);

  return (
    <PageContainer size={'lg'}>
      <PageHeader>
        <NavigationBack
          label="Tools"
          buttonProps={{ onClick: () => navigate('/tools') }}
          hide={!isContext(NodifiIntegrations.mycrm)}
        />
        <PageTitle title="BAS Profit Calculator" actions={pageTitleActions} />
      </PageHeader>
      <PageContent>
        <FormProvider {...methods}>
          <BASCalculatorForm />
        </FormProvider>
      </PageContent>
    </PageContainer>
  );
};
