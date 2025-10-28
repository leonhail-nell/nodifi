import { CrmLoaderData } from '@nodifi/loaders';
import { tools as paths } from '@nodifi/paths/shared/tools.paths';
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

const StatementOfPosition = () => {
  const { methods } = useStatementOfPositionForm();
  const { isNodifiCRM } = useRouteLoaderData<CrmLoaderData>(paths.tools.path);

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
        <NavigationBack label="Tools" to={paths.tools.href()} hide={isNodifiCRM} />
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
