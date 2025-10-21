import { zodResolver } from '@hookform/resolvers/zod';
import {
  EquifaxEnumsAddressType,
  EquifaxEnumsCommercialAccountTypeCode,
  EquifaxEnumsFormRequestPermissionType,
  EquifaxEnumsInterfaceScoreCard,
} from '@nodifi/types';
import { filterReportRequestDetailsFields, getEquifaxDefaultAddressValues } from '@nodifi/utils';
import { useState } from 'react';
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
} from '../../../../components';
import { useEquifaxApplyReport, useEquifaxGetApplyReport } from '../../../../hooks';
import { EquifaxReportRequestDetailsSchema, EquifaxReportsApplyOptionsSchema } from '../../../../schemas';
import { EquifaxReportMethodEnum, EquifaxRequestErrorType } from '../../../../types';

const newScoreSeekerReportSchema = z.object({
  reportsApplyOptions: EquifaxReportsApplyOptionsSchema,
  reportRequestDetails: EquifaxReportRequestDetailsSchema,
});

type NewScoreSeekerReportType = z.infer<typeof newScoreSeekerReportSchema>;

export const EquifaxNewCommercialApplyReportPage = () => {
  const [loading, setLoading] = useState(false);
  const [requestError, setRequestError] = useState<EquifaxRequestErrorType | null>(null);
  const navigate = useNavigate();
  const params = useParams();
  const { data: reportData, isSuccess } = useEquifaxGetApplyReport(params?.id);

  const methods = useForm<NewScoreSeekerReportType>({
    resolver: zodResolver(newScoreSeekerReportSchema),
    defaultValues: {
      reportsApplyOptions: {
        accountTypeCode: EquifaxEnumsCommercialAccountTypeCode.BridgingFinance,
        consentAndReport: [],
        permissionType: EquifaxEnumsFormRequestPermissionType.Commercial,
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

    ...(isSuccess && {
      values: {
        reportsApplyOptions: {
          accountTypeCode:
            reportData?.formRequest.accountTypeCode ?? EquifaxEnumsCommercialAccountTypeCode.BridgingFinance,
          enquiryAmount: reportData?.formRequest.enquiryAmount ?? '',
          scorecardId: reportData?.formRequest.scorecardId ?? [],
          consentAndReport: reportData?.formRequest.consentAndReport ?? [],
          permissionType: reportData?.formRequest.permissionType ?? EquifaxEnumsFormRequestPermissionType.Consumer,
        },
        reportRequestDetails: {
          reportMethod: reportData?.formRequest.reportMethod ?? EquifaxReportMethodEnum.PersonalDetails,
          fileNumber: reportData?.formRequest.fileNumber,
          firstGivenName: reportData?.formRequest.firstGivenName,
          familyName: reportData?.formRequest.familyName,
          otherGivenName: reportData?.formRequest.otherGivenName,
          gender: reportData?.formRequest.gender,
          driversLicenceNumber: reportData?.formRequest.driversLicenceNumber,
          dateOfBirth: new Date(reportData?.formRequest.dateOfBirth ?? ''),
          employerName: reportData?.formRequest.employerName,
          currentAddress: {
            placeId: '',
            ...(reportData?.formRequest.currentAddress ??
              getEquifaxDefaultAddressValues(EquifaxEnumsAddressType.Current)),
          },
          previousAddress: {
            placeId: '',
            ...(reportData?.formRequest.previousAddress ??
              getEquifaxDefaultAddressValues(EquifaxEnumsAddressType.Current)),
          },
        },
      },
    }),
  });

  const { handleSubmit, watch, getValues } = methods;

  const applyEquifaxReport = useEquifaxApplyReport();

  const reportMethodValue = watch('reportRequestDetails.reportMethod');

  const handleRunReport = async (values: NewScoreSeekerReportType) => {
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
        dateOfBirth: reportRequestDetails.dateOfBirth as string,
        previousAddress: isPreviousAddressComplete ? previousAddress : undefined,
      })
      .then((response) => {
        navigate(`/equifax/commercial-apply/${response.id}`);
      })
      .catch((error) => {
        setRequestError(error.response);
      });
  };

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label="Equifax Reports" buttonProps={{ onClick: () => navigate(`/equifax`) }} />
        <PageTitle title={`${loading ? '' : 'New '}Equifax Commercial Apply Report`} />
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
            title={`Retrieving Equifax Commercial Apply Report for ${getValues(
              'reportRequestDetails.firstGivenName'
            )} ${getValues('reportRequestDetails.familyName')}`}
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
