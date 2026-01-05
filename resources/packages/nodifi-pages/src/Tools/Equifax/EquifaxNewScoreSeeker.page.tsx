import { zodResolver } from '@hookform/resolvers/zod';
import { tools as paths } from '@nodifi/paths/shared/tools.paths';
import {
  EquifaxEnumsAddressType,
  EquifaxEnumsConsumerAccountTypeCode,
  EquifaxEnumsFormRequestPermissionType,
  EquifaxEnumsFormRequestScoreSeekerReportType,
  EquifaxEnumsInterfaceScoreCard,
} from '@nodifi/types';
import {
  EquifaxReportError,
  EquifaxReportMethodEnum,
  EquifaxReportRequestDetails,
  EquifaxReportRequestDetailsSchema,
  EquifaxReportRunning,
  EquifaxReportsScoreSeekerOptions,
  EquifaxReportsScoreSeekerOptionsSchema,
  EquifaxRequestErrorType,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useCurrentUser,
  useEquifaxGetScoreSeekerReport,
  useEquifaxRunScoreSeeker,
} from '@nodifi/ui';
import { getEquifaxDefaultAddressValues } from '@nodifi/utils';
import { useCallback, useEffect, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { Navigate, useNavigate, useParams } from 'react-router';
import { z } from 'zod';

const newScoreSeekerReportSchema = z.object({
  scoreSeekerOptions: EquifaxReportsScoreSeekerOptionsSchema,
  reportRequestDetails: EquifaxReportRequestDetailsSchema,
});

type NewScoreSeekerReportType = z.infer<typeof newScoreSeekerReportSchema>;

const EquifaxNewScoreSeeker = () => {
  const [loading, setLoading] = useState(false);
  const [requestError, setRequestError] = useState<EquifaxRequestErrorType | null>(null);
  const { data: userData, isSuccess: isUserSuccess } = useCurrentUser();
  const navigate = useNavigate();
  const params = useParams();
  const { data: reportData, isFetched } = useEquifaxGetScoreSeekerReport(params?.id);

  const methods = useForm<NewScoreSeekerReportType>({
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

    await createEquifaxScoreSeeker
      .mutateAsync({
        ...values.scoreSeekerOptions,
        ...values.reportRequestDetails,
        previousAddress: isPreviousAddressComplete ? previousAddress : undefined,
      })
      .then((response) => {
        navigate(paths.tools.equifax.scoreSeeker.report.href(response.id));
      })
      .catch((error) => {
        setRequestError(error.response);
      });
  };

  const setFormValues = useCallback(() => {
    if (isFetched && reportData) {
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
  }, [reportData, isFetched, setValue, getValues]);

  useEffect(() => {
    if (params?.id) setFormValues();
  }, [params?.id, setFormValues]);

  if (isUserSuccess && !userData.user.userSettings.internal) {
    return <Navigate to={paths.tools.equifax.href()} />;
  }

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label="Equifax Reports" to={paths.tools.equifax.href()} />}
          title={`${loading ? '' : 'New '}Score Seeker Report`}
        />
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
              onClick: () => handleSubmit(handleRunReport, (errors) => console.error('Form errors: ', errors))(),
            }}
          />
        </>
      )}
    </PageContainer>
  );
};

export default EquifaxNewScoreSeeker;
