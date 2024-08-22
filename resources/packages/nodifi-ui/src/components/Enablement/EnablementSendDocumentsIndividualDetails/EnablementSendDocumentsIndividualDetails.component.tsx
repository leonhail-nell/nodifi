import { KeyValue } from '@/components';
import { IndividualDetailsStatusVariant } from '@/constants';
import { Checkbox, Chip, ListItem, ListItemButton, ListItemIcon, ListItemText, Stack, Typography } from '@mui/material';

interface EnablementSendDocumentsIndividualDetailsProps {
  individual: App.Enablement.Data.IndividualDetailsData;
  checked: boolean;
  onChange: (id: string) => void;
}

export const EnablementSendDocumentsIndividualDetails = ({
  individual,
  checked,
  onChange,
}: EnablementSendDocumentsIndividualDetailsProps) => {
  return (
    <ListItem disablePadding divider>
      <ListItemButton onClick={() => onChange(individual.id)} dense>
        <ListItemIcon>
          <Checkbox
            edge="start"
            checked={checked}
            value={individual.id}
            tabIndex={-1}
            disableRipple
            inputProps={{ 'aria-labelledby': individual.id }}
          />
        </ListItemIcon>
        <ListItemText>
          <Typography variant="body2">{individual.name}</Typography>
          <Stack direction={'row'} spacing={1} alignItems={'start'} justifyContent={'start'}>
            <Stack display={'block'} width={'24%'}>
              <Typography color={(theme) => theme.palette.text.secondary} noWrap>
                Privacy Statement
              </Typography>
              <Chip
                size="small"
                variant={IndividualDetailsStatusVariant[individual.privacyStatement]}
                label={individual.privacyStatement}
              />
            </Stack>
            <Stack display={'block'} width={'15%'}>
              <Typography color={(theme) => theme.palette.text.secondary} noWrap>
                Fact Find
              </Typography>
              <Chip
                size="small"
                variant={IndividualDetailsStatusVariant[individual.factFind]}
                label={individual.factFind}
              />
            </Stack>
            <KeyValue
              keyText="Mobile Number"
              valueText={individual.mobileNumber}
              width={'20%'}
              keyProps={{
                noWrap: true,
              }}
              valueProps={{
                noWrap: true,
              }}
            />
            <KeyValue
              keyText="Email Address"
              valueText={individual.email}
              keyProps={{
                noWrap: true,
              }}
              valueProps={{
                noWrap: false,
              }}
            />
          </Stack>
        </ListItemText>
      </ListItemButton>
    </ListItem>
  );
};
