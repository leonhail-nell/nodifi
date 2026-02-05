import BusinessOutlined from '@mui/icons-material/BusinessOutlined';
import EmailOutlined from '@mui/icons-material/EmailOutlined';
import OpenInNew from '@mui/icons-material/OpenInNew';
import PhoneOutlined from '@mui/icons-material/PhoneOutlined';
import StickyNote2OutlinedIcon from '@mui/icons-material/StickyNote2Outlined';
import { Avatar, Box, Checkbox, Divider, IconButton, Stack, styled, Typography } from '@mui/material';
import { individuals as individualsPaths } from '@nodifi/paths/shared/individuals.paths';
import { organisations as organisationsPaths } from '@nodifi/paths/shared/organisations.paths';
import { CrmDealsEnumDealRole, TypeOfCrmDealsEnumDealRole } from '@nodifi/types';
import { useNavigate } from 'react-router-dom';
import { BusinessTypes } from '../../../constants';

interface ContactDetailsProps {
  contact: App.Crm.Deals.Data.Responses.IndividualData | App.Crm.Deals.Data.Responses.OrganisationData;
  selectedDealRoles: TypeOfCrmDealsEnumDealRole[];
  onToggleDealRoles: (role: TypeOfCrmDealsEnumDealRole) => void;
  isOrganisation: boolean;
}

const StyledAvatar = styled(Avatar)(({ theme }) => ({
  backgroundColor: theme.palette.blueGrey[50],
  borderRadius: 8,
  height: 32,
  width: 32,
  fontSize: 16,
}));

export const RelatedContactDetails = ({
  contact,
  selectedDealRoles,
  onToggleDealRoles,
  isOrganisation,
}: ContactDetailsProps) => {
  const navigate = useNavigate();

  return (
    <Stack spacing={2} sx={{ px: 3, py: 2 }}>
      <Stack spacing={0.5}>
        <Stack direction="row" spacing={1} alignItems="center">
          <Typography variant="body2" flexGrow={1}>
            {contact.name}
          </Typography>
          <IconButton
            size="small"
            onClick={() =>
              isOrganisation
                ? window.open(organisationsPaths.organisations.organisation.home.href(contact.id), '_blank')
                : window.open(individualsPaths.individuals.individual.home.href(contact.id), '_blank')
            }
          >
            <OpenInNew fontSize="small" color="primary" />
          </IconButton>
        </Stack>
        {'phone' in contact && contact.phone && (
          <Stack direction="row" spacing={1} alignItems="center">
            <StyledAvatar>
              <PhoneOutlined fontSize="inherit" color="action" />
            </StyledAvatar>
            <Stack>
              <Typography variant="small">Phone</Typography>
              <Typography>{contact.phone}</Typography>
            </Stack>
          </Stack>
        )}
        {'email' in contact && contact.email && (
          <Stack direction="row" spacing={1} alignItems="center">
            <StyledAvatar>
              <EmailOutlined fontSize="inherit" color="action" />
            </StyledAvatar>
            <Stack>
              <Typography variant="small">Email</Typography>
              <Typography>{contact.email}</Typography>
            </Stack>
          </Stack>
        )}
        {'abn' in contact && contact.abn && (
          <Stack direction="row" spacing={1} alignItems="center">
            <StyledAvatar>
              <StickyNote2OutlinedIcon fontSize="inherit" color="action" />
            </StyledAvatar>
            <Stack>
              <Typography variant="small">ABN</Typography>
              <Typography>{contact.abn}</Typography>
            </Stack>
          </Stack>
        )}
        {'acn' in contact && contact.acn && (
          <Stack direction="row" spacing={1} alignItems="center">
            <StyledAvatar>
              <StickyNote2OutlinedIcon fontSize="inherit" color="action" />
            </StyledAvatar>
            <Stack>
              <Typography variant="small">ACN</Typography>
              <Typography>{contact.acn}</Typography>
            </Stack>
          </Stack>
        )}
      </Stack>
      <Stack spacing={1}>
        <Typography variant="body2">Deal Role</Typography>
        <Stack spacing={1}>
          {Object.values(CrmDealsEnumDealRole).map((role) => (
            <Box
              key={role}
              sx={(theme) => ({
                border: 1,
                borderRadius: 1,
                borderColor: theme.palette.grey[300],
                cursor: 'pointer',
                padding: 0.5,
              })}
              onClick={() => onToggleDealRoles(role)}
            >
              <Stack direction="row" spacing={1} alignItems="center">
                <Checkbox
                  checked={selectedDealRoles.includes(role)}
                  sx={(theme) => ({
                    color: theme.palette.grey[300],
                  })}
                />
                <Typography variant="label">{role}</Typography>
              </Stack>
            </Box>
          ))}
        </Stack>
      </Stack>
      {contact.relatedOrganisations && contact.relatedOrganisations.length > 0 && (
        <>
          <Divider />
          <Stack spacing={2}>
            <Typography variant="body2">Related Organisations</Typography>
            <Stack spacing={2}>
              {contact.relatedOrganisations.map((org) => (
                <Stack
                  key={org.id}
                  direction="row"
                  spacing={2}
                  justifyContent={'center'}
                  alignItems={'center'}
                  sx={(theme) => ({
                    border: 1,
                    borderRadius: 1,
                    borderColor: theme.palette.grey[300],
                    padding: 2,
                  })}
                >
                  <Avatar
                    variant="rounded"
                    sx={{
                      backgroundColor: 'primary.lighter',
                    }}
                  >
                    <BusinessOutlined color="primary" />
                  </Avatar>
                  <Stack sx={{ flex: 1 }}>
                    <Stack direction="row" spacing={1} alignItems="center">
                      <Typography variant="small" fontWeight={'bold'} color="text.secondary">
                        {org.role} for
                      </Typography>
                      <Typography variant="body2">
                        <strong>{org.name}</strong>
                      </Typography>
                    </Stack>
                    <Typography variant="small" color="text.secondary">
                      {BusinessTypes[org.type]}
                      {org.abn && ` • ABN ${org.abn}`}
                      {org.acn && ` • ACN ${org.acn}`}
                    </Typography>
                  </Stack>
                  <IconButton
                    size="small"
                    onClick={() => navigate(organisationsPaths.organisations.organisation.home.href(contact.id))}
                  >
                    <OpenInNew color="primary" />
                  </IconButton>
                </Stack>
              ))}
            </Stack>
          </Stack>
        </>
      )}
    </Stack>
  );
};
