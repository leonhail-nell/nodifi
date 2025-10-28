import { CrmLoaderData } from '@nodifi/loaders';
import { tools as paths } from '@nodifi/paths/shared/tools.paths';
import {
  BASCalculatorForm,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
  useBASCalculatorExport,
  useBusinessActivityStatementForm,
  useRouteLoaderData,
} from '@nodifi/ui';
import { useCallback, useMemo } from 'react';
import { FormProvider, useWatch } from 'react-hook-form';

const BASCalculator = () => {
  const { methods, getValues } = useBusinessActivityStatementForm();
  const { isNodifiCRM } = useRouteLoaderData<CrmLoaderData>(paths.tools.path);
  const { mutate: calculatorExport, isLoading } = useBASCalculatorExport();

  const name = useWatch({
    control: methods.control,
    name: 'input.name',
  });

  const handleExport = useCallback(
    () =>
      calculatorExport({
        name: getValues('input.name'),
        description: getValues('input.description'),
        fiscalQuarters: getValues('input.fiscalQuarters'),
      }),
    [getValues, calculatorExport]
  );

  const pageTitleActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Export',
        onClick: handleExport,
        variant: 'light',
        disabled: name === '',
        loading: isLoading,
      },
    ];
  }, [name, handleExport, isLoading]);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label="Tools" to={paths.tools.href()} hide={isNodifiCRM} />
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

export default BASCalculator;
