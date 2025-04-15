import { zodResolver } from '@hookform/resolvers/zod';
import {
  EquifaxEnumsAddressType,
  EquifaxEnumsConsumerAccountTypeCode,
  EquifaxEnumsFormRequestPermissionType,
  EquifaxEnumsInterfaceScoreCard,
} from '@nodifi/types';
import { useCallback, useEffect, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import { z } from 'zod';
import {
  EquifaxReportError,
  EquifaxReportRequestDetails,
  EquifaxReportRunning,
  EquifaxReportsApplyOptions,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '../../components';
import { useEquifaxApplyReport, useEquifaxGetApplyReport } from '../../hooks';
import { EquifaxReportRequestDetailsSchema, EquifaxReportsApplyOptionsSchema } from '../../schemas';
import { EquifaxReportMethodEnum, EquifaxRequestErrorType } from '../../types';
import { filterReportRequestDetailsFields, getEquifaxDefaultAddressValues } from '../../utils';

const newScoreSeekerReportSchema = z.object({
  reportsApplyOptions: EquifaxReportsApplyOptionsSchema,
  reportRequestDetails: EquifaxReportRequestDetailsSchema,
});

export const EquifaxNewApplyReportPage = () => {
  const [loading, setLoading] = useState(false);
  const [requestError, setRequestError] = useState<EquifaxRequestErrorType | null>(null);
  const navigate = useNavigate();
  const params = useParams();
  const { data: reportData, isFetched } = useEquifaxGetApplyReport(params?.id);

  const methods = useForm<EquifaxReportsApplyOptions & EquifaxReportRequestDetails>({
    resolver: zodResolver(newScoreSeekerReportSchema),
    defaultValues: {
      reportsApplyOptions: {
        accountTypeCode: EquifaxEnumsConsumerAccountTypeCode.AutoLoan,
        consentAndReport: [],
        permissionType: EquifaxEnumsFormRequestPermissionType.Consumer,
        scorecardId: [
          EquifaxEnumsInterfaceScoreCard.OneScore,
          EquifaxEnumsInterfaceScoreCard.Comprehensive,
          EquifaxEnumsInterfaceScoreCard.Negative,
        ],
      },
      reportRequestDetails: {
        reportMethod: EquifaxReportMethodEnum.PersonalDetails,
        currentAddress: getEquifaxDefaultAddressValues(EquifaxEnumsAddressType.Current),
        previousAddress: getEquifaxDefaultAddressValues(EquifaxEnumsAddressType.Previous),
      },
    },
    mode: 'onSubmit',
  });

  const { handleSubmit, setValue, getValues, watch } = methods;

  const applyEquifaxReport = useEquifaxApplyReport();

  const reportMethodValue = watch('reportRequestDetails.reportMethod');

  const handleRunReport = async (values: EquifaxReportsApplyOptions & EquifaxReportRequestDetails) => {
    const { previousAddress } = values.reportRequestDetails;

    setLoading(true);

    const isPreviousAddressComplete =
      !!previousAddress?.countryCode &&
      !!previousAddress?.postcode &&
      !!previousAddress?.state &&
      !!previousAddress?.streetName &&
      !!previousAddress?.streetNumber &&
      !!previousAddress?.streetType &&
      !!previousAddress?.suburb &&
      !!previousAddress?.unitNumber;

    const reportRequestDetails = filterReportRequestDetailsFields(reportMethodValue, values.reportRequestDetails);

    await applyEquifaxReport
      .mutateAsync({
        ...values.reportsApplyOptions,
        ...reportRequestDetails,
        previousAddress: isPreviousAddressComplete ? previousAddress : undefined,
      })
      .then((response) => {
        navigate(`/equifax/apply/${response.id}`);
      })
      .catch((error) => {
        setRequestError(error.response);
      });
  };

  const setFormValues = useCallback(() => {
    if (reportData) {
      setValue('reportsApplyOptions', {
        ...getValues('reportsApplyOptions'),
        accountTypeCode: reportData.formRequest.accountTypeCode,
        enquiryAmount: reportData.formRequest.enquiryAmount ?? '',
        scorecardId: reportData.formRequest.scorecardId ?? [],
        consentAndReport: reportData.formRequest.consentAndReport ?? [],
      });

      setValue('reportRequestDetails', {
        ...getValues('reportRequestDetails'),
        reportMethod: reportData.formRequest.reportMethod,
        ...(reportData.formRequest.reportMethod === EquifaxReportMethodEnum.FileNumber
          ? {
              fileNumber: reportData.formRequest.fileNumber,
            }
          : {
              firstGivenName: reportData.formRequest.firstGivenName,
              familyName: reportData.formRequest.familyName,
              otherGivenName: reportData.formRequest.otherGivenName,
              gender: reportData.formRequest.gender,
              driversLicenceNumber: reportData.formRequest.driversLicenceNumber,
              dateOfBirth: new Date(reportData.formRequest.dateOfBirth ?? ''),
              employerName: reportData.formRequest.employerName,
              currentAddress: reportData.formRequest.currentAddress,
            }),
        ...(reportData.formRequest.previousAddress && {
          previousAddress: reportData.formRequest.previousAddress,
        }),
      });
    }
  }, [reportData, setValue, getValues]);

  useEffect(() => {
    if (params?.id && isFetched) setFormValues();
  }, [params?.id, isFetched, setFormValues]);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label="Equifax Reports" buttonProps={{ onClick: () => navigate(`/equifax`) }} />
        <PageTitle title={`${loading ? '' : 'New '}Equifax Apply Report`} />
      </PageHeader>
      {loading ? (
        requestError ? (
          <EquifaxReportError
            title={requestError.statusText}
            message={requestError?.data?.message.toString() ?? ''}
            code={requestError.status}
            buttonProps={{
              onClick: () => {
                setLoading(false);
                setRequestError(null);
              },
            }}
          />
        ) : (
          <EquifaxReportRunning
            title={`Retrieving Equifax Apply Report for ${getValues('reportRequestDetails.firstGivenName')} ${getValues(
              'reportRequestDetails.familyName'
            )}`}
          />
        )
      ) : (
        <>
          <PageContent spacing={4}>
            <FormProvider {...methods}>
              <EquifaxReportsApplyOptions />
              <EquifaxReportRequestDetails />
            </FormProvider>
          </PageContent>
          <PageActions
            primaryAction={{
              text: 'Run Report',
              onClick: () => handleSubmit(handleRunReport, (errors) => console.error('Form errors: ', errors))(),
            }}
          />
        </>
      )}
    </PageContainer>
  );
};
