import AddLinkOutlined from '@mui/icons-material/AddLinkOutlined';
import BusinessOutlined from '@mui/icons-material/BusinessOutlined';
import PermIdentityOutlined from '@mui/icons-material/PermIdentityOutlined';
import { Avatar, Box, IconButton, Stack, styled, Typography } from '@mui/material';
import { BusinessTypes } from '../../../constants';

const StyledAvatar = styled(Avatar)(({ theme }) => ({
  backgroundColor: theme.palette.success.lighter,
  borderRadius: 4,
  height: 40,
  width: 40,
  fontSize: 16,
}));

export const UnlinkedApplicantList = ({
  applicant,
  isBusiness,
  onLinkClick,
}: {
  applicant: App.Crm.Deals.Data.Responses.PersonData | App.Crm.Deals.Data.Responses.BusinessData;
  isBusiness: boolean;
  onLinkClick?: () => void;
}) => {
  const getBusinessDisplayTitle = (business: App.Crm.Deals.Data.Responses.BusinessData) => {
    return business.businessType || business.abn
      ? `${business.businessType ? BusinessTypes[business.businessType] : ''} ${business.abn ? `• ABN ${business.abn}` : ''}`
      : '';
  };

  const getPersonDisplayTitle = (person: App.Crm.Deals.Data.Responses.PersonData) => {
    return person.phone || person.email ? `${person.phone ?? ''} • ${person.email ?? ''}` : '';
  };

  return (
    <Box
      key={applicant.id}
      sx={{
        border: (theme) => `2px solid ${theme.palette.grey[300]}`,
        borderRadius: 1,
        width: '100%',
        padding: 1,
        marginTop: 1,
      }}
    >
      <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
        <Stack direction={'row'} spacing={1} alignItems={'center'}>
          <StyledAvatar
            sx={(theme) => ({
              backgroundColor: isBusiness ? theme.palette.primary.lighter : theme.palette.success.lighter,
            })}
          >
            {isBusiness ? <BusinessOutlined color={'primary'} /> : <PermIdentityOutlined color={'success'} />}
          </StyledAvatar>
          <Stack>
            <Typography>{applicant.name}</Typography>
            <Typography variant={'small'} color={'textSecondary'}>
              {isBusiness
                ? getBusinessDisplayTitle(applicant as App.Crm.Deals.Data.Responses.BusinessData)
                : getPersonDisplayTitle(applicant as App.Crm.Deals.Data.Responses.PersonData)}
            </Typography>
          </Stack>
        </Stack>
        <IconButton
          onClick={onLinkClick}
          color={'success'}
          sx={(theme) => ({
            backgroundColor: theme.palette.success.lighter,
            '.MuiSvgIcon-root': {
              fill: theme.palette.success.main,
            },
          })}
        >
          <AddLinkOutlined color={'success'} />
        </IconButton>
      </Stack>
    </Box>
  );
};
