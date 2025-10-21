import { Checkbox, Chip, ListItem, ListItemButton, ListItemIcon, ListItemText, Stack, Typography } from '@mui/material';
import { useState } from 'react';
import { Modal } from '../../constants';
import { useModal } from '../../hooks';
import { BaseDrawer } from '../common/BaseDrawer/BaseDrawer.component';
import { KeyValue } from '../common/KeyValue.component';

export const SendBIDOrCPDDocumentDrawer = ({
  people = [],
  onSend,
}: {
  people: App.ApplicationForms.RoleTree.Data.Responses.PersonEntityData[];
  onSend?: (data: App.ApplicationForms.RoleTree.Data.Responses.PersonEntityData[]) => void;
}) => {
  const [, close, isOpen] = useModal(Modal.SendBIDOrCPDDocumentDrawer);
  const [selectedApplicants, setSelectedApplicants] = useState<string[]>([]);

  return (
    <BaseDrawer
      title={'Send BID/CPD Document'}
      open={isOpen}
      onClose={close}
      disableContentPadding
      primaryAction={{
        text: 'Send',
        onClick: () => onSend?.(people.filter((person) => selectedApplicants.includes(person.id))),
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: close,
      }}
      PaperProps={{
        sx: { overflow: 'hidden', width: { xs: '100%', sm: '95%', md: '80%', lg: '35%', xl: '35%' } },
      }}
    >
      {people.map((person) => (
        <ListItem key={person.id} disablePadding divider>
          <ListItemButton
            onClick={() =>
              setSelectedApplicants((previousSelectedApplicants) => {
                if (previousSelectedApplicants.includes(person.id)) {
                  return previousSelectedApplicants.filter((prev) => prev !== person.id);
                }

                return [...previousSelectedApplicants, person.id];
              })
            }
            dense
          >
            <ListItemIcon>
              <Checkbox
                edge="start"
                checked={selectedApplicants.includes(person.id)}
                value={person.id}
                tabIndex={-1}
                disableRipple
                inputProps={{ 'aria-labelledby': person.id }}
              />
            </ListItemIcon>
            <ListItemText>
              <Typography variant={'h6'}>{person.name}</Typography>
              <Stack direction={'row'} spacing={2} alignItems={'start'} justifyContent={'start'}>
                <Stack display={'block'} width={'24%'}>
                  <Typography sx={{ color: (theme) => theme.palette.text.secondary }} noWrap>
                    BID Document
                  </Typography>
                  <Chip size="small" variant={'success'} label={'Sent'} />
                </Stack>
                <KeyValue
                  keyText="Mobile Number"
                  valueText={person.phone}
                  keyProps={{
                    noWrap: true,
                  }}
                  valueProps={{
                    noWrap: true,
                  }}
                />
                <KeyValue
                  keyText="Email Address"
                  valueText={person.email}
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
      ))}
    </BaseDrawer>
  );
};
