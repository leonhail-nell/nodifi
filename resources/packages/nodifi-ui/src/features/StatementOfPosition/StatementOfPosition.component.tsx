import {
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
  StatementOfPositionForm,
} from '@/components';
import { NodifiIntegrations } from '@/constants';
import { useEmbed, useStatementOfPositionForm, useStatementOfPositionFormExport } from '@/hooks';
import { useMemo } from 'react';
import { FormProvider } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

export const StatementOfPosition = () => {
  const { methods } = useStatementOfPositionForm();
  const { isContext } = useEmbed();
  const navigate = useNavigate();

  const { getValues, handleSubmit } = methods;

  const { handleExport, isLoading } = useStatementOfPositionFormExport(getValues, handleSubmit);

  const pageActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Export',
        variant: 'light',
        onClick: handleExport,
        disabled: getValues('input.name') === '' || getValues('input.description') === '',
        loading: isLoading,
      },
    ];
  }, [handleExport, getValues, isLoading]);

  return (
    <PageContainer size="lg">
      <PageHeader>
        <NavigationBack
          label="Tools"
          buttonProps={{ onClick: () => navigate('/tools') }}
          hide={!isContext(NodifiIntegrations.mycrm)}
        />
        <PageTitle title="Statement of Position" actions={pageActions} />
      </PageHeader>
      <PageContent>
        <FormProvider {...methods}>
          <StatementOfPositionForm />
        </FormProvider>
      </PageContent>
    </PageContainer>
  );
};
