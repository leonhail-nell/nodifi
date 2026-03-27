import EditOutlined from '@mui/icons-material/EditOutlined';
import { Button, Chip, Stack, styled, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { applications } from '@nodifi/paths/shared/applications.paths';
import { groups } from '@nodifi/paths/shared/groups.paths';
import { individuals } from '@nodifi/paths/shared/individuals.paths';
import { organisations } from '@nodifi/paths/shared/organisations.paths';
import { NodifiEnumKindsBusiness } from '@nodifi/types';
import { formatAbnAcn, formatPhoneWithPattern, getKindById } from '@nodifi/utils';
import { ReactNode, useMemo } from 'react';
import { useParams } from 'react-router-dom';
import { Modal } from '../../constants/modal';
import {
  useApplication,
  useBusinessOrCommercialLayoutRoute,
  useGetGroup,
  useGetIndividual,
  useGetOrganisation,
  useModal,
  useRoleTree,
  useRouteHandle,
} from '../../hooks';
import { ContactLink } from './ContactLink.component';
import { DetailsPageSubtitle } from './DetailsPageSubtitle.component';
import { EditApplicationDescriptionDialog } from './EditApplicationDescriptionDialog.component';
import { CoPilotIcon } from './Icons/CoPilotIcon.component';
import { PageAlert } from './Page/PageAlert.component';
import { PageTitle } from './Page/PageTitle.component';
import { PageWrapper } from './Page/PageWrapper.component';

const StyledChip = styled(Chip)(() => ({
  borderRadius: 4,
}));

export const DetailsPageTitle = () => {
  const { application, individual, organisation, group } = useParams();
  const { isRoute } = useBusinessOrCommercialLayoutRoute();
  const { context } = useRouteHandle();

  const { data: applicationData } = useApplication(application);
  const { data: individualData } = useGetIndividual(individual);
  const { data: organisationData } = useGetOrganisation(organisation);
  const { data: groupData } = useGetGroup(group);
  const { data: roleTreeData } = useRoleTree(isRoute ? application : undefined);

  const [openDescriptionDialog] = useModal(Modal.EditApplicationDescriptionDialog);

  const detailsPageTitleData: {
    [key: string]: {
      title: string;
      subtitle?: ReactNode;
      description?: string | null;
      roles?: string[];
      showCoPilot?: boolean;
      showLocked?: boolean;
      applicationDetails?: {
        enquiryReference?: string;
        description?: string;
      };
    };
  } = useMemo(() => {
    return {
      [individuals.individuals.path]: {
        title: individualData?.fullname || '',
        subtitle: (
          <Stack spacing={0.8} direction={'row'} alignItems={'center'} flexWrap={'wrap'}>
            {[
              individualData?.phone && {
                type: 'phone',
                component: (
                  <ContactLink
                    variant="h6"
                    href={`tel:${individualData.phone}`}
                    value={formatPhoneWithPattern(individualData.phone)}
                  />
                ),
              },
              individualData?.email && {
                type: 'email',
                component: (
                  <ContactLink variant="h6" href={`mailto:${individualData.email}`} value={individualData.email} />
                ),
              },
              individualData?.postalAddress?.state && {
                type: 'state',
                component: <Typography variant="h6">{individualData.postalAddress.state}</Typography>,
              },
            ]
              .filter(Boolean)
              .map((item, index, items) => (
                <Stack spacing={0.8} direction={'row'} alignItems={'center'} key={item.type}>
                  {item.component}
                  {index < items.length - 1 && <Typography variant="h6"> • </Typography>}
                </Stack>
              ))}
          </Stack>
        ),
      },
      [organisations.organisations.path]: {
        title: organisationData?.displayName || '',
        subtitle: [
          getKindById(NodifiEnumKindsBusiness, organisationData?.organisationType).name,
          formatAbnAcn(organisationData?.abn),
          formatAbnAcn(organisationData?.acn),
        ]
          .filter(Boolean)
          .join(' • '),
      },
      [groups.groups.path]: {
        title: groupData?.name || '',
        subtitle: 'Group',
      },
      [applications.applications.path]: {
        title:
          (roleTreeData?.consolidatedGroupName ? roleTreeData?.consolidatedGroupName : applicationData?.name) || '',
        subtitle: applicationData?.applicationType
          ? t(`${applicationData?.applicationType}.type`, { ns: 'enablementApplicationType' })
          : null,
        description: applicationData?.isCoPilot
          ? t('headerDescription', { ns: 'enablementCoPilot' })
          : applicationData?.applicationType
            ? t(`${applicationData?.applicationType}.description`, { ns: 'enablementApplicationType' })
            : null,
        showCoPilot: applicationData?.isCoPilot && !applicationData?.applicationUserContext?.isCoPilotReferredBy,
        showLocked:
          applicationData?.isCoPilot &&
          applicationData?.applicationUserContext?.isCoPilotReferredBy &&
          applicationData.applicationUserContext.isEditApplicationDisabled,
        applicationDetails: {
          enquiryReference: applicationData?.enquiryReference ?? undefined,
          description: applicationData?.description ?? undefined,
        },
      },
    };
  }, [applicationData, roleTreeData, individualData, organisationData, groupData]);

  if (!context || !detailsPageTitleData[context]) {
    return null;
  }

  return (
    <Stack>
      <PageTitle
        title={detailsPageTitleData[context].title}
        subtitle={
          <DetailsPageSubtitle
            title={detailsPageTitleData[context].subtitle}
            description={detailsPageTitleData[context].description}
          />
        }
        variant={'compact'}
        endAdornment={
          <Stack direction={'row'} alignItems={'center'} spacing={1}>
            {detailsPageTitleData[context].roles && detailsPageTitleData[context].roles.length > 0 && (
              <Stack direction={'row'} spacing={1}>
                {detailsPageTitleData[context].roles.map((role: string) => (
                  <StyledChip label={role} variant="info" size="small" key={role} />
                ))}
              </Stack>
            )}

            {detailsPageTitleData[context].applicationDetails && (
              <Stack alignItems={'flex-end'}>
                <Typography variant={'body2'}>
                  {detailsPageTitleData[context].applicationDetails.enquiryReference || '\u00A0'}
                </Typography>
                {applicationData?.description ? (
                  <Stack direction={'row'} spacing={0.5} sx={{ cursor: 'pointer' }} onClick={openDescriptionDialog}>
                    <Typography color={'textSecondary'}>
                      {detailsPageTitleData[context].applicationDetails.description}
                    </Typography>
                    <EditOutlined color={'info'} fontSize={'small'} />
                  </Stack>
                ) : (
                  <Button
                    size={'small'}
                    variant={'text'}
                    endIcon={<EditOutlined />}
                    color={'info'}
                    onClick={openDescriptionDialog}
                  >
                    Add Description
                  </Button>
                )}
                <EditApplicationDescriptionDialog
                  description={detailsPageTitleData[context].applicationDetails.description}
                />
              </Stack>
            )}
          </Stack>
        }
      />

      {detailsPageTitleData[context].showCoPilot && (
        <PageWrapper variant="compact">
          <PageAlert
            variant="compact"
            color="nodifi-blue"
            icon={<CoPilotIcon variant={'light'} sx={{ mt: 0.3 }} />}
            label="Co-Pilot Activated"
            sx={{ width: '100%' }}
          />
        </PageWrapper>
      )}

      {detailsPageTitleData[context].showLocked && (
        <PageWrapper variant="compact">
          <PageAlert
            severity="info"
            label={
              <Typography variant="body2">This application is locked and cannot be edited at this time.</Typography>
            }
            sx={{ width: '100%' }}
          />
        </PageWrapper>
      )}
    </Stack>
  );
};
