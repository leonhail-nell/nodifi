import {
  EquifaxReportError,
  EquifaxReportRequestDetails,
  EquifaxReportRequestDetailsSchema,
  EquifaxReportRunning,
  EquifaxReportsScoreSeekerOptions,
  EquifaxReportsScoreSeekerOptionsSchema,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '@/components';
import { useCurrentUser, useEquifaxRunScoreSeeker } from '@/hooks';
import { EquifaxReportMethodEnum, EquifaxRequestErrorType } from '@/types';
import {
  EquifaxEnumsAddressType,
  EquifaxEnumsFormRequestCountryCodeType,
  EquifaxEnumsFormRequestPermissionType,
  EquifaxEnumsFormRequestScoreSeekerReportType,
  EquifaxEnumsInterfaceScoreCard,
} from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { useEffect, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';
import { z } from 'zod';

const newScoreSeekerReportSchema = z.object({
  scoreSeekerOptions: EquifaxReportsScoreSeekerOptionsSchema,
  reportRequestDetails: EquifaxReportRequestDetailsSchema,
});

export const EquifaxNewScoreSeekerPage = () => {
  const [loading, setLoading] = useState(false);
  const [requestError, setRequestError] = useState<EquifaxRequestErrorType | null>(null);
  const { data: userData, isSuccess: isUserSuccess } = useCurrentUser();
  const navigate = useNavigate();

  const methods = useForm<EquifaxReportsScoreSeekerOptions & EquifaxReportRequestDetails>({
    resolver: zodResolver(newScoreSeekerReportSchema),
    defaultValues: {
      scoreSeekerOptions: {
        reportType: EquifaxEnumsFormRequestScoreSeekerReportType.WhatIf,
        accountTypeCode: 'AL',
        permissionType: EquifaxEnumsFormRequestPermissionType.ConsumerCommercial,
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

  const { handleSubmit, getValues } = methods;

  const createEquifaxScoreSeeker = useEquifaxRunScoreSeeker();

  const handleRunReport = async (values: EquifaxReportsScoreSeekerOptions & EquifaxReportRequestDetails) => {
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

    await createEquifaxScoreSeeker
      .mutateAsync({
        ...values.scoreSeekerOptions,
        ...values.reportRequestDetails,
        previousAddress: isPreviousAddressComplete ? previousAddress : undefined,
      })
      .then((response) => {
        navigate(`/equifax/score-seeker/${response.id}`);
      })
      .catch((error) => {
        setRequestError(error.response);
      });
  };

  useEffect(() => {
    if (isUserSuccess && !userData.user.userSettings.internal) {
      navigate(`/equifax`);
    }
  }, [userData, isUserSuccess, navigate]);

  return (
    <PageContainer sx={{ height: 'calc(100vh - 250px)' }} size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label="Equifax Reports" buttonProps={{ onClick: () => navigate(`/equifax`) }} />
        <PageTitle title={loading ? 'Score Seeker Report' : 'New Score Seeker Report'} />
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
            title={`Retrieving Equifax Score Seeker Report for ${getValues(
              'reportRequestDetails.firstGivenName'
            )} ${getValues('reportRequestDetails.familyName')}`}
          />
        )
      ) : (
        <>
          <PageContent spacing={4}>
            <FormProvider {...methods}>
              <EquifaxReportsScoreSeekerOptions />
              <EquifaxReportRequestDetails isScoreseeker />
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
