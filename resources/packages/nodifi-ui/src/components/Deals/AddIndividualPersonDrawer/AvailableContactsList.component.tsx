import { Collapse, FormControlLabel, ListItem, ListItemButton, Radio, Stack, Typography } from '@mui/material';
import { formatPhoneWithPattern } from '@nodifi/utils';
import { useCallback, useMemo } from 'react';
import { Control, useWatch } from 'react-hook-form';
import { useCurrentUser, useDebounce, useGetDuplicateIndividuals } from '../../../hooks';
import { AddIndividualPersonFormSchemaType } from '../../../schemas';
import { KeyValue } from '../../common/KeyValue.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { CheckboxField } from '../../Forms/CheckboxField.component';
import { AvailableContactListItem, ContactData } from './AvailableContactListItem.component';

interface AvailableContactsListProps {
  control: Control<AddIndividualPersonFormSchemaType>;
  contacts: ContactData[];
  selection: ContactData | null;
  onAddContact: () => void;
  onContactSelect: (contact: ContactData) => void;
}

export const AvailableContactsList = ({
  control,
  contacts,
  selection,
  onAddContact,
  onContactSelect,
}: AvailableContactsListProps) => {
  const { isNewCrm } = useCurrentUser();
  const [firstName, lastName, phone, email] = useWatch({
    control,
    name: ['firstName', 'lastName', 'phone', 'email'],
  });

  const {
    firstName: debouncedFirstName,
    lastName: debouncedLastName,
    phone: debouncedPhone,
    email: debouncedEmail,
  } = useDebounce({ firstName, lastName, phone, email }, 800);

  const { data: duplicateData, isError } = useGetDuplicateIndividuals(
    {
      firstName: debouncedFirstName,
      lastName: debouncedLastName,
      phone: debouncedPhone,
      email: debouncedEmail,
    },
    {
      enabled: isNewCrm && Boolean(debouncedFirstName && debouncedLastName),
      throwOnError: false,
    }
  );

  const hasPossibleDuplicates = useMemo(() => duplicateData && duplicateData.length > 0, [duplicateData]);

  const handleAddContactClick = useCallback(() => {
    if (hasPossibleDuplicates) return;

    onAddContact();
  }, [hasPossibleDuplicates, onAddContact]);

  return (
    <Stack flexGrow={1} overflow={'auto'}>
      <ListItem divider disablePadding>
        <ListItemButton onClick={handleAddContactClick} sx={{ px: 3 }}>
          <Stack direction={'row'} spacing={2} alignItems={'center'} width={'100%'}>
            <Radio checked={!selection} tabIndex={-1} disableRipple sx={{ p: 0 }} />
            <Stack direction={'column'} spacing={2} justifyItems={'center'} width={'100%'}>
              <Stack>
                <Typography color={'info'} fontWeight={500}>
                  Add Contact
                </Typography>
                <Typography variant={'small'} color={'info.main'}>
                  Create a new person contact record.
                </Typography>
              </Stack>
              <Collapse in={!selection} timeout={'auto'} unmountOnExit>
                <LayoutGrid container columnSpacing={3} rowSpacing={1} breakPoints={{ xs: 3, sm: 6 }}>
                  <KeyValue keyText={'First Name'} valueText={firstName || ''} />
                  <KeyValue keyText={'Last Name'} valueText={lastName || ''} />
                  <KeyValue keyText={'Phone'} valueText={formatPhoneWithPattern(phone || '')} />
                  <KeyValue keyText={'Email'} valueText={email || ''} />
                </LayoutGrid>
                {hasPossibleDuplicates && (
                  <Stack spacing={1}>
                    <Typography color={'error.main'}>
                      Duplicate contact found, unable to add a new contact. Please select the matched contact from the
                      results.
                    </Typography>

                    <FormControlLabel
                      label={'Duplicates checked'}
                      onClick={(e) => e.stopPropagation()}
                      control={<CheckboxField control={control} name={`duplicateChecked`} />}
                    />
                  </Stack>
                )}
                {isError && (
                  <Typography color={'error.main'}>
                    Error checking for duplicates. Please try again or contact support if the issue persists.
                  </Typography>
                )}
              </Collapse>
            </Stack>
          </Stack>
        </ListItemButton>
      </ListItem>

      {contacts.map((contact) => (
        <AvailableContactListItem
          key={contact.id}
          contact={contact}
          selected={selection?.id === contact.id}
          onSelect={onContactSelect}
        />
      ))}

      {contacts.length === 0 && (
        <Stack sx={{ py: 4 }} alignItems={'center'}>
          <Typography color={'text.secondary'}>No contacts found</Typography>
        </Stack>
      )}
    </Stack>
  );
};
