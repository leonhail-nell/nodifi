import PermIdentityOutlinedIcon from '@mui/icons-material/PermIdentityOutlined';
import PrivacyTipOutlinedIcon from '@mui/icons-material/PrivacyTipOutlined';
import RequestQuoteOutlinedIcon from '@mui/icons-material/RequestQuoteOutlined';
import TaskOutlinedIcon from '@mui/icons-material/TaskOutlined';
import { Avatar, Divider, FormControlLabel, Stack, Switch, Typography } from '@mui/material';
import {
  EnablementDirectIntegrationsEnumsComplianceTerm,
  EnablementEnumsIndividualDetailsStatus,
  TypeOfEnablementDirectIntegrationsEnumsComplianceTerm,
} from '@nodifi/types';
import { useCallback } from 'react';
import { useParams } from 'react-router-dom';
import { DirectIntegrationsComplianceBackgrounds, DirectIntegrationsComplianceColors } from '../../../constants';
import {
  useApplication,
  useGetCurrentDirectIntegration,
  useGetDirectIntegrationsValidation,
  useUpdateComplianceStatus,
} from '../../../hooks';
import { useNotifications } from '../../../providers';

export const DirectIntegrationsComplianceSection = () => {
  const { application } = useParams();
  const { data: applicationData } = useApplication(application);
  const { data: validationData } = useGetDirectIntegrationsValidation(application, {
    useErrorBoundary: true,
  });
  const { addNotification } = useNotifications();
  const { refetch: refetchCurrentData } = useGetCurrentDirectIntegration(application);

  const { mutate: updateComplianceStatus } = useUpdateComplianceStatus();

  const handleChange = useCallback(
    (personId: string, term: TypeOfEnablementDirectIntegrationsEnumsComplianceTerm, accepted: boolean) => {
      if (!application) {
        return addNotification({
          severity: 'error',
          title: 'Failed updating compliance status.',
        });
      }
      updateComplianceStatus(
        {
          application,
          data: {
            personId,
            term,
            accepted,
          },
        },
        {
          onSuccess: () => {
            refetchCurrentData();
            addNotification({
              severity: 'success',
              title: 'Compliance status has been updated.',
            });
          },
          onError: () =>
            addNotification({
              severity: 'error',
              title: 'Failed updating compliance status.',
            }),
        }
      );
    },
    [updateComplianceStatus, addNotification, application, refetchCurrentData]
  );

  return (
    <Stack direction={{ xs: 'column', md: 'row' }} spacing={2}>
      <Stack spacing={2} width={300}>
        <Typography variant="h3">Compliance</Typography>
        <Typography color="text.secondary">
          Send missing compliance documents for individuals or indicate they have been manually filed.
        </Typography>
      </Stack>

      <Stack spacing={2} divider={<Divider />}>
        {validationData?.compliance.individuals.map((individual) => (
          <Stack key={individual.email} spacing={2}>
            <Stack direction="row" alignItems="center" spacing={1}>
              <Avatar variant="rounded" sx={{ backgroundColor: 'green.50' }}>
                <PermIdentityOutlinedIcon color="success" />
              </Avatar>
              <Stack>
                <Stack direction={'row'} spacing={2} alignItems={'center'}>
                  <Typography variant="body2">{individual.name}</Typography>
                  <Typography variant="small">{individual.role}</Typography>
                </Stack>
                <Typography variant="small">
                  {individual.mobileNumber} • {individual.email}
                </Typography>
              </Stack>
            </Stack>
            <Stack direction="row" alignItems="center" justifyContent="space-between">
              <Stack direction="row" spacing={2}>
                {individual.bidStatus && (
                  <Stack direction="row" spacing={1} alignItems="center">
                    <Avatar
                      variant="circular"
                      sx={{
                        backgroundColor: DirectIntegrationsComplianceBackgrounds[individual.bidStatus],
                        width: 28,
                        height: 28,
                      }}
                    >
                      <TaskOutlinedIcon
                        color={DirectIntegrationsComplianceColors[individual.bidStatus]}
                        fontSize="small"
                      />
                    </Avatar>
                    <Stack direction="row" alignItems="center" flexWrap={'wrap'}>
                      <Typography variant="body2" mr={1}>
                        BID
                      </Typography>
                      <Typography>{individual.bidStatus}</Typography>
                    </Stack>
                  </Stack>
                )}
                {individual.privacyStatementStatus && (
                  <Stack direction="row" spacing={1} alignItems="center">
                    <Avatar
                      variant="circular"
                      sx={{
                        backgroundColor: DirectIntegrationsComplianceBackgrounds[individual.privacyStatementStatus],
                        width: 28,
                        height: 28,
                      }}
                    >
                      <PrivacyTipOutlinedIcon
                        color={DirectIntegrationsComplianceColors[individual.privacyStatementStatus]}
                        fontSize="small"
                      />
                    </Avatar>
                    <Stack direction="row" alignItems="center" flexWrap={'wrap'}>
                      <Typography variant="body2" mr={1}>
                        Privacy
                      </Typography>
                      <Typography>{individual.privacyStatementStatus}</Typography>
                    </Stack>
                  </Stack>
                )}
                {!applicationData?.isCommercial &&
                  individual.role !== 'Non-Borrowing Spouse' &&
                  individual.creditGuideStatus && (
                    <Stack direction="row" spacing={1} alignItems="center">
                      <Avatar
                        variant="circular"
                        sx={{
                          backgroundColor: DirectIntegrationsComplianceBackgrounds[individual.creditGuideStatus],
                          width: 28,
                          height: 28,
                        }}
                      >
                        <RequestQuoteOutlinedIcon
                          color={DirectIntegrationsComplianceColors[individual.creditGuideStatus]}
                          fontSize="small"
                        />
                      </Avatar>
                      <Stack direction="row" alignItems="center" flexWrap={'wrap'}>
                        <Typography variant="body2" mr={1}>
                          Credit Guide & Quote
                        </Typography>
                        <Typography>{individual.creditGuideStatus}</Typography>
                      </Stack>
                    </Stack>
                  )}
              </Stack>
            </Stack>
            <Stack>
              {individual.bidStatus && individual.bidStatus !== EnablementEnumsIndividualDetailsStatus.Signed && (
                <FormControlLabel
                  control={
                    <Switch
                      defaultChecked={individual.bidStatus === EnablementEnumsIndividualDetailsStatus.ManuallySigned}
                      onChange={(_e, checked) =>
                        handleChange(individual.id, EnablementDirectIntegrationsEnumsComplianceTerm.Bid, checked)
                      }
                    />
                  }
                  label={
                    <Typography color="text.secondary">
                      BID document has manually been signed and filed against the application.
                    </Typography>
                  }
                />
              )}
              {(applicationData?.isCommercial || individual.role === 'Non-Borrowing Spouse') &&
                individual.privacyStatementStatus !== EnablementEnumsIndividualDetailsStatus.Signed && (
                  <FormControlLabel
                    control={
                      <Switch
                        defaultChecked={
                          individual.privacyStatementStatus === EnablementEnumsIndividualDetailsStatus.ManuallySigned
                        }
                        onChange={(_e, checked) =>
                          handleChange(individual.id, EnablementDirectIntegrationsEnumsComplianceTerm.Privacy, checked)
                        }
                      />
                    }
                    label={
                      <Typography color="text.secondary">
                        Privacy disclosure has manually been signed and filed against the application.
                      </Typography>
                    }
                  />
                )}
              {!applicationData?.isCommercial &&
                individual.role !== 'Non-Borrowing Spouse' &&
                (individual.privacyStatementStatus !== EnablementEnumsIndividualDetailsStatus.Signed ||
                  individual.creditGuideStatus !== EnablementEnumsIndividualDetailsStatus.Signed) && (
                  <FormControlLabel
                    control={
                      <Switch
                        defaultChecked={
                          individual.privacyStatementStatus === EnablementEnumsIndividualDetailsStatus.ManuallySigned &&
                          individual.creditGuideStatus === EnablementEnumsIndividualDetailsStatus.ManuallySigned
                        }
                        onChange={(_e, checked) =>
                          handleChange(
                            individual.id,
                            EnablementDirectIntegrationsEnumsComplianceTerm.PrivacyAndCreditGuideQuote,
                            checked
                          )
                        }
                      />
                    }
                    label={
                      <Typography color="text.secondary">
                        Privacy disclosure and credit guide and quote has manually been signed and filed against the
                        application.
                      </Typography>
                    }
                  />
                )}
            </Stack>
          </Stack>
        ))}
      </Stack>
    </Stack>
  );
};
