import { CrmLoaderData } from '@/routes/loaders/crmLoader';
import { paths } from '@/routes/paths';
import {
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
  StatementOfPositionForm,
  useRouteLoaderData,
  useStatementOfPositionForm,
  useStatementOfPositionFormExport,
} from '@nodifi/ui';
import { useMemo } from 'react';
import { FormProvider, useWatch } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

const StatementOfPosition = () => {
  const { methods } = useStatementOfPositionForm();
  const { isNodifiCRM } = useRouteLoaderData<CrmLoaderData>(paths.tools.path);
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
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label="Tools" buttonProps={{ onClick: () => navigate('/tools') }} hide={isNodifiCRM} />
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

export default StatementOfPosition;
