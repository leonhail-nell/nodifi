import { zodResolver } from '@hookform/resolvers/zod';
import { tools as paths } from '@nodifi/paths/shared/tools.paths';
import { EquifaxEnumsCollateralClass, EquifaxEnumsSerialNumberType } from '@nodifi/types';
import {
  EquifaxPPSRSearch,
  EquifaxPPSRSearchSchema,
  EquifaxPPSRSearchSchemaType,
  EquifaxReportError,
  EquifaxReportRunning,
  EquifaxRequestErrorType,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useEquifaxGetPPSRDetails,
  useEquifaxRunPPSRSearch,
} from '@nodifi/ui';
import { useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router';

const EquifaxNewPPSRReport = () => {
  const [requestError, setRequestError] = useState<EquifaxRequestErrorType | null>(null);
  const navigate = useNavigate();
  const params = useParams();
  const { data: reportData } = useEquifaxGetPPSRDetails(params?.id);
  const { mutate: equifaxPPSRSearch, isPending } = useEquifaxRunPPSRSearch();

  const methods = useForm<EquifaxPPSRSearchSchemaType>({
    resolver: zodResolver(EquifaxPPSRSearchSchema),
    defaultValues: {
      collateralClass: EquifaxEnumsCollateralClass.MotorVehicle,
      numberType: EquifaxEnumsSerialNumberType.Vin,
      searchTerm: '',
    },
    mode: 'onSubmit',
    values: {
      collateralClass: reportData?.formRequest.collateralClass ?? EquifaxEnumsCollateralClass.MotorVehicle,
      numberType: reportData?.formRequest.numberType ?? EquifaxEnumsSerialNumberType.Vin,
      searchTerm: reportData?.formRequest.searchTerm ?? '',
    },
  });

  const { handleSubmit } = methods;

  const handleRunReport = () => {
    handleSubmit(
      (values) =>
        equifaxPPSRSearch(
          {
            collateralClass: values.collateralClass,
            numberType: values.numberType,
            searchTerm: values.searchTerm,
          },
          {
            onSuccess: (response) => {
              navigate(paths.tools.equifax.ppsr.report.href(response.id));
            },
            onError: (error) => setRequestError(error?.response),
          }
        ),
      (errors) => {
        console.error('Form errors: ', errors);
      }
    )();
  };

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label="Equifax Reports" to={paths.tools.equifax.href()} />}
          title={`PPSR Search`}
        />
      </PageHeader>

      {!isPending && requestError && (
        <EquifaxReportError
          title={requestError.statusText}
          message={requestError?.data?.message.toString() ?? ''}
          code={requestError.status}
          buttonProps={{
            onClick: () => {
              setRequestError(null);
            },
          }}
        />
      )}

      {isPending && !requestError && <EquifaxReportRunning title={`Running PPSR Search.`} />}

      {!isPending && !requestError && (
        <>
          <PageContent spacing={4}>
            <FormProvider {...methods}>
              <EquifaxPPSRSearch />
            </FormProvider>
          </PageContent>
          <PageActions
            primaryAction={{
              text: 'Run Report',
              onClick: handleRunReport,
            }}
          />
        </>
      )}
    </PageContainer>
  );
};

export default EquifaxNewPPSRReport;
