import { CrmLoaderData } from '@nodifi/loaders';
import { tools as paths } from '@nodifi/paths/shared/tools.paths';
import {
  ActionButtons,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleActionButtons,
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

  const pageActions = useMemo((): ActionButtons[] => {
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
        <PageTitle
          startAdornment={<NavigationBack label="Tools" to={paths.tools.href()} hide={isNodifiCRM} />}
          title="Statement of Position"
          endAdornment={<PageTitleActionButtons actions={pageActions} />}
        />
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
