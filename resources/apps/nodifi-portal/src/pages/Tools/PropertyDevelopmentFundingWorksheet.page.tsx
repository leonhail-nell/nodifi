import { CrmLoaderData } from '@/routes/loaders/crmLoader';
import { paths } from '@/routes/paths';
import {
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
  PropertyDevelopmentFundingWorksheetForm,
  usePropertyDevelopmentFundingWorksheetForm,
  usePropertyDevelopmentFundingWorksheetFormExport,
  useRouteLoaderData,
} from '@nodifi/ui';
import { useMemo } from 'react';
import { FormProvider, useWatch } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

export const PropertyDevelopmentFundingWorksheet = () => {
  const { isNodifiCRM } = useRouteLoaderData<CrmLoaderData>(paths.tools.path);
  const { methods } = usePropertyDevelopmentFundingWorksheetForm();
  const navigate = useNavigate();

  const {
    formState: { errors },
    handleSubmit,
  } = methods;

  const name = useWatch({
    control: methods.control,
    name: 'input.calculatorName',
  });

  const { handleExport, isLoading } = usePropertyDevelopmentFundingWorksheetFormExport(handleSubmit);

  const pageActions = useMemo((): PageTitleProps['actions'] => {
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
        <NavigationBack label="Tools" buttonProps={{ onClick: () => navigate('/tools') }} hide={isNodifiCRM} />
        <PageTitle title={'Property Development Funding Worksheet'} actions={pageActions} />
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
