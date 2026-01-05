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
  PropertyDevelopmentFundingWorksheetForm,
  usePropertyDevelopmentFundingWorksheetForm,
  usePropertyDevelopmentFundingWorksheetFormExport,
  useRouteLoaderData,
} from '@nodifi/ui';
import { useMemo } from 'react';
import { FormProvider, useWatch } from 'react-hook-form';

const PropertyDevelopmentFundingWorksheet = () => {
  const { isNodifiCRM } = useRouteLoaderData<CrmLoaderData>(paths.tools.path);
  const { methods } = usePropertyDevelopmentFundingWorksheetForm();

  const {
    formState: { errors },
    handleSubmit,
  } = methods;

  const name = useWatch({
    control: methods.control,
    name: 'input.calculatorName',
  });

  const { handleExport, isLoading } = usePropertyDevelopmentFundingWorksheetFormExport(handleSubmit);

  const pageActions = useMemo((): ActionButtons[] => {
    return [
      {
        label: 'Export',
        variant: 'light',
        disabled: Object.keys(errors).length > 0 || name === '',
        onClick: handleExport,
        loading: isLoading,
      },
    ];
  }, [errors, handleExport, isLoading, name]);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label="Tools" to={paths.tools.href()} hide={isNodifiCRM} />}
          title={'Property Development Funding Worksheet'}
          endAdornment={<PageTitleActionButtons actions={pageActions} />}
        />
      </PageHeader>
      <PageContent>
        <FormProvider {...methods}>
          <PropertyDevelopmentFundingWorksheetForm />
        </FormProvider>
      </PageContent>
    </PageContainer>
  );
};

export default PropertyDevelopmentFundingWorksheet;
