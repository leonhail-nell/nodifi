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
  StatementOfPositionForm,
} from '../components';
import { NodifiIntegrations } from '../constants';
import { useEmbed, useStatementOfPositionForm, useStatementOfPositionFormExport } from '../hooks';

export const StatementOfPosition = () => {
  const { methods } = useStatementOfPositionForm();
  const { isContext } = useEmbed();
  const navigate = useNavigate();

  const { handleSubmit } = methods;

  const name = useWatch({
    control: methods.control,
    name: 'input.name',
  });

  const { handleExport, isLoading } = useStatementOfPositionFormExport(handleSubmit);

  const pageActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Export',
        variant: 'light',
        onClick: handleExport,
        disabled: name === '',
        loading: isLoading,
      },
    ];
  }, [name, handleExport, isLoading]);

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
