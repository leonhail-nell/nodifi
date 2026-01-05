import { CrmLoaderData } from '@nodifi/loaders';
import { tools as paths } from '@nodifi/paths/shared/tools.paths';
import {
  ActionButtons,
  BASCalculatorForm,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleActionButtons,
  useBASCalculatorExport,
  useBusinessActivityStatementForm,
  useRouteLoaderData,
} from '@nodifi/ui';
import { useCallback, useMemo } from 'react';
import { FormProvider, useWatch } from 'react-hook-form';

const BASCalculator = () => {
  const { methods, getValues } = useBusinessActivityStatementForm();
  const { isNodifiCRM } = useRouteLoaderData<CrmLoaderData>(paths.tools.path);
  const { mutate: calculatorExport, isPending } = useBASCalculatorExport();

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

  const pageActions = useMemo((): ActionButtons[] => {
    return [
      {
        label: 'Export',
        onClick: handleExport,
        variant: 'light',
        disabled: name === '',
        loading: isPending,
      },
    ];
  }, [name, handleExport, isPending]);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label="Tools" to={paths.tools.href()} hide={isNodifiCRM} />}
          title="BAS Profit Calculator"
          endAdornment={<PageTitleActionButtons actions={pageActions} />}
        />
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
