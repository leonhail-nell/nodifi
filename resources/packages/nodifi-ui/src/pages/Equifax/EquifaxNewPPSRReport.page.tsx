import { zodResolver } from '@hookform/resolvers/zod';
import { EquifaxEnumsCollateralClass, EquifaxEnumsSearchMethod, EquifaxEnumsSerialNumberType } from '@nodifi/types';
import { useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import {
  EquifaxPPSRSearch,
  EquifaxReportError,
  EquifaxReportRunning,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '../../components';
import { useEquifaxGetPPSRDetails, useEquifaxRunPPSRSearch } from '../../hooks';
import { EquifaxPPSRSearchSchema, EquifaxPPSRSearchSchemaType } from '../../schemas';
import { EquifaxRequestErrorType } from '../../types';

export const EquifaxNewPPSRReportPage = () => {
  const [requestError, setRequestError] = useState<EquifaxRequestErrorType | null>(null);
  const navigate = useNavigate();
  const params = useParams();
  const { data: reportData } = useEquifaxGetPPSRDetails(params?.id);
  const { mutate: equifaxPPSRSearch, isLoading } = useEquifaxRunPPSRSearch();

  const methods = useForm<EquifaxPPSRSearchSchemaType>({
    resolver: zodResolver(EquifaxPPSRSearchSchema),
    defaultValues: {
      searchMethod: EquifaxEnumsSearchMethod.SerialNumber,
      collateralClass: EquifaxEnumsCollateralClass.MotorVehicle,
      numberType: EquifaxEnumsSerialNumberType.Vin,
      validateVIN: false,
      searchTerm: '',
    },
    mode: 'onSubmit',
    values: {
      searchMethod: reportData?.formRequest.searchMethod ?? EquifaxEnumsSearchMethod.SerialNumber,
      collateralClass: reportData?.formRequest.collateralClass ?? EquifaxEnumsCollateralClass.MotorVehicle,
      numberType: reportData?.formRequest.numberType ?? EquifaxEnumsSerialNumberType.Vin,
      validateVIN: !!reportData?.formRequest.validateVIN,
      searchTerm: reportData?.formRequest.searchTerm ?? '',
    },
  });

  const { handleSubmit } = methods;

  const handleRunReport = () => {
    handleSubmit(
      (values) =>
        equifaxPPSRSearch(
          values.searchMethod === EquifaxEnumsSearchMethod.SerialNumber
            ? { ...values }
            : {
                searchMethod: values.searchMethod,
                searchTerm: values.searchTerm,
              },
          {
            onSuccess: (response) => {
              navigate(`/equifax/ppsr/${response?.id}`);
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
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label="Equifax Reports" buttonProps={{ onClick: () => navigate(`../`) }} />
        <PageTitle title={`PPSR Search`} />
      </PageHeader>

      {!isLoading && requestError && (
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

      {isLoading && !requestError && <EquifaxReportRunning title={`Running PPSR Search.`} />}

      {!isLoading && !requestError && (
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
