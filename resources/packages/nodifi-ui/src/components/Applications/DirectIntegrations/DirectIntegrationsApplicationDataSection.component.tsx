import EditOutlined from '@mui/icons-material/EditOutlined';
import InfoOutlinedIcon from '@mui/icons-material/InfoOutlined';
import WarningAmber from '@mui/icons-material/WarningAmber';
import { Divider, IconButton, Stack, Typography } from '@mui/material';
import { TypeOfEnablementApplicationValidationEnumsLocation } from '@nodifi/types';
import { useParams } from 'react-router-dom';
import { useGetDirectIntegrationsValidation } from '../../../hooks';
import { DirectIntegrationsApplicationDataSectionItem } from './DirectIntegrationsApplicationDataSectionItem.component';

export const DirectIntegrationsApplicationDataSection = ({
  onEdit,
}: {
  onEdit: (location: TypeOfEnablementApplicationValidationEnumsLocation) => void;
}) => {
  const { application } = useParams();
  const { data: validationData } = useGetDirectIntegrationsValidation(application);

  return (
    <Stack direction={{ xs: 'column', md: 'row' }} spacing={2}>
      <Stack minWidth={300} maxWidth={300}>
        <Typography variant="h3">Application Data</Typography>
        <Typography color="text.secondary">
          Please ensure all warnings
          <WarningAmber color="warning" sx={{ fontSize: '16px', verticalAlign: 'middle', mx: 0.5 }} />
          are resolved prior to submission. Data insights
          <InfoOutlinedIcon color="info" sx={{ fontSize: '16px', verticalAlign: 'middle', mx: 0.5 }} />
          are recommended for a successful application, but not mandatory when sending the application to the lender.
        </Typography>
      </Stack>

      <Stack spacing={2} flexGrow={1}>
        {validationData?.application.locations.map((location, index) => (
          <Stack spacing={2} key={`${location.location}-${index}`}>
            <Stack>
              <Stack direction="row" justifyContent="space-between">
                <Typography variant="h4">{location.location}</Typography>
                <IconButton color={'primary'} onClick={() => onEdit(location.location)}>
                  <EditOutlined fontSize={'small'} />
                </IconButton>
              </Stack>
              <Divider />
            </Stack>
            {location.sections.map((section) => (
              <DirectIntegrationsApplicationDataSectionItem section={section} key={section.title} />
            ))}
          </Stack>
        ))}
      </Stack>
    </Stack>
  );
};
