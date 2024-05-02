import {
  EquifaxReportError,
  EquifaxReportRequestDetails,
  EquifaxReportRequestDetailsSchema,
  EquifaxReportRunning,
  EquifaxReportsApplyOptions,
  EquifaxReportsApplyOptionsSchema,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '@/components';
import { useEquifaxApplyReport } from '@/hooks';
import { EquifaxReportMethodEnum, EquifaxRequestErrorType } from '@/types';
import {
  EquifaxEnumsAddressType,
  EquifaxEnumsFormRequestCountryCodeType,
  EquifaxEnumsFormRequestPermissionType,
  EquifaxEnumsInterfaceScoreCard,
} from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { useEffect, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';
import { z } from 'zod';

const newScoreSeekerReportSchema = z.object({
  reportsApplyOptions: EquifaxReportsApplyOptionsSchema,
  reportRequestDetails: EquifaxReportRequestDetailsSchema,
});

export const EquifaxNewApplyReportPage = () => {
  const [loading, setLoading] = useState(false);
  const [requestError, setRequestError] = useState<EquifaxRequestErrorType | null>(null);
  const navigate = useNavigate();

  const methods = useForm<EquifaxReportsApplyOptions & EquifaxReportRequestDetails>({
    resolver: zodResolver(newScoreSeekerReportSchema),
    defaultValues: {
      reportsApplyOptions: {
        accountTypeCode: 'AL',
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
        currentAddress: {
          placeId: '',
          streetNumber: '',
          streetName: '',
          streetType: '',
          suburb: '',
          state: '',
          postcode: '',
          countryCode: EquifaxEnumsFormRequestCountryCodeType.Australia,
          unitNumber: '',
          type: EquifaxEnumsAddressType.Current,
          fullAddress: '',
        },
        previousAddress: {
          placeId: '',
          streetNumber: '',
          streetName: '',
          streetType: '',
          suburb: '',
          state: '',
          postcode: '',
          countryCode: EquifaxEnumsFormRequestCountryCodeType.Australia,
          unitNumber: '',
          type: EquifaxEnumsAddressType.Previous,
          fullAddress: '',
        },
      },
    },
    mode: 'onSubmit',
  });

  const { handleSubmit, setValue, watch, unregister, getValues } = methods;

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

    await applyEquifaxReport
      .mutateAsync({
        ...values.reportsApplyOptions,
        ...values.reportRequestDetails,
        previousAddress: isPreviousAddressComplete ? previousAddress : undefined,
      })
      .then((response) => {
        navigate(`/equifax/apply/${response.id}`);
      })
      .catch((error) => {
        setRequestError(error.response);
      });
  };

  useEffect(() => {
    if (reportMethodValue === EquifaxReportMethodEnum.FileNumber) {
      unregister([
        'reportRequestDetails.currentAddress',
        'reportRequestDetails.firstGivenName',
        'reportRequestDetails.familyName',
        'reportRequestDetails.gender',
        'reportRequestDetails.driversLicenceNumber',
        'reportRequestDetails.dateOfBirth',
        'reportRequestDetails.employerName',
        'reportRequestDetails.otherGivenName',
      ]);
    } else {
      setValue('reportRequestDetails.currentAddress', {
        placeId: '',
        streetName: '',
        suburb: '',
        state: '',
        streetNumber: '',
        streetType: '',
        postcode: '',
        unitNumber: '',
        countryCode: EquifaxEnumsFormRequestCountryCodeType.Australia,
        type: EquifaxEnumsAddressType.Current,
        fullAddress: '',
      });
    }
  }, [reportMethodValue, unregister, setValue]);

  return (
    <PageContainer sx={{ height: 'calc(100vh - 250px)' }} size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label="Equifax Reports" buttonProps={{ onClick: () => navigate(`/equifax`) }} />
        <PageTitle title={loading ? 'New Equifax Apply Report' : 'Equifax Apply Report'} />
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
              onClick: () => handleSubmit(handleRunReport)(),
            }}
          />
        </>
      )}
    </PageContainer>
  );
};
