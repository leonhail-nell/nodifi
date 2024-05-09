import {
  EquifaxReportError,
  EquifaxReportRequestDetails,
  EquifaxReportRunning,
  EquifaxReportsScoreSeekerOptions,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '@/components';
import { useCurrentUser, useEquifaxGetScoreSeekerReport, useEquifaxRunScoreSeeker } from '@/hooks';
import { EquifaxReportRequestDetailsSchema, EquifaxReportsScoreSeekerOptionsSchema } from '@/schemas';
import { EquifaxReportMethodEnum, EquifaxRequestErrorType } from '@/types';
import {
  EquifaxEnumsAddressType,
  EquifaxEnumsConsumerAccountTypeCode,
  EquifaxEnumsFormRequestPermissionType,
  EquifaxEnumsFormRequestScoreSeekerReportType,
  EquifaxEnumsInterfaceScoreCard,
} from '@/types/enums';
import { getEquifaxDefaultAddressValues } from '@/utils';
import { zodResolver } from '@hookform/resolvers/zod';
import { useCallback, useEffect, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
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
  const params = useParams();
  const [scoreSeekerReportFetched, setScoreSeekerReportFetched] = useState(true);
  const { data: reportData, isFetched } = useEquifaxGetScoreSeekerReport(params?.id, scoreSeekerReportFetched);

  const methods = useForm<EquifaxReportsScoreSeekerOptions & EquifaxReportRequestDetails>({
    resolver: zodResolver(newScoreSeekerReportSchema),
    defaultValues: {
      scoreSeekerOptions: {
        reportType: EquifaxEnumsFormRequestScoreSeekerReportType.WhatIf,
        accountTypeCode: EquifaxEnumsConsumerAccountTypeCode.AutoLoan,
        permissionType: EquifaxEnumsFormRequestPermissionType.ConsumerCommercial,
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

  const { handleSubmit, getValues, setValue } = methods;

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

  const setFormValues = useCallback(() => {
    if (isFetched && reportData) {
      setScoreSeekerReportFetched(false);
      setValue('scoreSeekerOptions', {
        reportType: EquifaxEnumsFormRequestScoreSeekerReportType.WhatIf,
        accountTypeCode: reportData.formRequest.accountTypeCode,
        enquiryAmount: reportData.formRequest.enquiryAmount ?? '',
        scorecardId: reportData.formRequest.scorecardId ?? [],
        permissionType: reportData.formRequest.permissionType ?? [],
      });

      setValue('reportRequestDetails', {
        ...getValues('reportRequestDetails'),
        firstGivenName: reportData.formRequest.firstGivenName,
        familyName: reportData.formRequest.familyName,
        otherGivenName: reportData.formRequest.otherGivenName,
        gender: reportData.formRequest.gender,
        driversLicenceNumber: reportData.formRequest.driversLicenceNumber,
        dateOfBirth: new Date(reportData.formRequest.dateOfBirth ?? ''),
        employerName: reportData.formRequest.employerName,
        currentAddress: reportData.formRequest.currentAddress,
        ...(reportData.formRequest.previousAddress && {
          previousAddress: reportData.formRequest.previousAddress,
        }),
      });
    }
  }, [reportData, isFetched, setScoreSeekerReportFetched, setValue, getValues]);

  useEffect(() => {
    if (params?.id) setFormValues();
  }, [params?.id, setFormValues]);

  useEffect(() => {
    if (isUserSuccess && !userData.user.userSettings.internal) {
      navigate(`/equifax`);
    }
  }, [userData, isUserSuccess, navigate]);

  return (
    <PageContainer sx={{ height: 'calc(100vh - 250px)' }} size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label="Equifax Reports" buttonProps={{ onClick: () => navigate(`/equifax`) }} />
        <PageTitle title={`${loading ? '' : 'New '}Score Seeker Report`} />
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
