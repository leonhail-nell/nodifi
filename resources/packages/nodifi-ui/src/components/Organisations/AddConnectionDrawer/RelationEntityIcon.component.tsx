import BusinessOutlined from '@mui/icons-material/BusinessOutlined';
import PersonOutlineOutlined from '@mui/icons-material/PersonOutlineOutlined';
import { Box } from '@mui/material';

type RelationEntityIconProps = {
  isOrganisationEntity?: boolean;
};

export const RelationEntityIcon = ({ isOrganisationEntity = false }: RelationEntityIconProps) => {
  return (
    <Box
      sx={(theme) => ({
        minWidth: 40,
        height: 40,
        padding: 1,
        borderRadius: 4,
        backgroundColor: isOrganisationEntity ? theme.palette.primary.lighter : theme.palette.green[50],
        display: 'flex',
        alignItems: 'center',
        justifyContent: 'center',
      })}
    >
      {isOrganisationEntity ? <BusinessOutlined color={'primary'} /> : <PersonOutlineOutlined color={'success'} />}
    </Box>
  );
};
