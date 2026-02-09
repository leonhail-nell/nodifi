import { zodResolver } from '@hookform/resolvers/zod';
import LinkOutlined from '@mui/icons-material/LinkOutlined';
import { Divider, Stack, TextField } from '@mui/material';
import { useCallback, useMemo, useState } from 'react';
import { useForm } from 'react-hook-form';
import { MaskedPhoneField, useAddPerson } from '../../..';
import { BaseDrawerSizes } from '../../../constants';
import { useNotifications } from '../../../providers';
import { addIndividualPersonFormSchema, AddIndividualPersonFormSchemaType } from '../../../schemas';
import { BaseDrawer } from '../../common/BaseDrawer/BaseDrawer.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { ContactData } from './AvailableContactListItem.component';
import { AvailableContactsList } from './AvailableContactsList.component';

const mockContacts: ContactData[] = [
  {
    id: '1',
    firstName: 'John',
    middleName: 'Michael',
    lastName: 'Smith',
    email: 'john.smith@example.com',
    phone: '0412345678',
    type: 'individual',
  },
  {
    id: '2',
    firstName: 'Jane',
    middleName: null,
    lastName: 'Doe',
    email: 'jane.doe@example.com',
    phone: '',
    type: 'person',
  },
  {
    id: '408786384714268673',
    firstName: 'Kelly',
    middleName: null,
    lastName: 'Ultimo',
    email: 'kelly.ultimo@email.test',
    phone: '0400000000',
    type: 'individual',
  },
];

interface AddIndividualPersonDrawerProps {
  application: string;
  node: string;
  open: boolean;
  selectedKind: {
    id: string;
    name: string;
  };
  onClose: () => void;
}

export const AddIndividualPersonDrawer = ({
  application,
  node,
  open,
  selectedKind,
  onClose,
}: AddIndividualPersonDrawerProps) => {
  const [selection, setSelection] = useState<ContactData | null>(null);
  const { mutate: addContact } = useAddPerson();
  const { addNotification } = useNotifications();

  const {
    control,
    formState: { errors, isDirty },
    register,
    handleSubmit,
    reset,
  } = useForm<AddIndividualPersonFormSchemaType>({
    resolver: zodResolver(addIndividualPersonFormSchema),
    defaultValues: {
      firstName: '',
      lastName: '',
      phone: '',
      email: '',
      duplicateChecked: false,
      selectExisting: false,
      selectedPerson: '',
      selectedIndividual: '',
    },
  });

  const handleSelectContact = useCallback(
    (contact: ContactData) => {
      setSelection(contact);
      reset({
        firstName: contact.firstName,
        lastName: contact.lastName,
        phone: contact.phone ?? '',
        email: contact.email ?? '',
        duplicateChecked: false,
        selectExisting: true,
        // Will update to use Enum once BE pr go in
        selectedPerson: contact.type === 'person' ? contact.id : '',
        selectedIndividual: contact.type === 'individual' ? contact.id : '',
      });
    },
    [reset]
  );

  const handleReset = useCallback(() => {
    setSelection(null);
    reset({
      firstName: '',
      lastName: '',
      phone: '',
      email: '',
      duplicateChecked: false,
      selectExisting: false,
      selectedPerson: '',
      selectedIndividual: '',
    });
  }, [reset]);

  const handleClose = useCallback(() => {
    handleReset();
    onClose();
  }, [onClose, handleReset]);

  const handleLinkContact = useCallback(() => {
    if (selection) {
      addContact(
        {
          application,
          node,
          data: {
            selectExisting: true,
            personId: selection.id ?? '',
            partKindId: selectedKind.id,
          },
        },
        {
          onSuccess: () => {
            addNotification({ title: 'Contact linked successfully.', severity: 'success' });
            handleClose();
          },
          onError: () => {
            addNotification({ title: 'Failed to link contact.', severity: 'error' });
          },
        }
      );

      return;
    }

    handleSubmit((data) => {
      addContact(
        {
          application,
          node,
          data: {
            partKindId: selectedKind.id,
            selectExisting: false,
            purpose: '',
            role: '',
            personId: '',
            personalDetails: {
              firstName: data.firstName,
              middleName: '',
              lastName: data.lastName,
              phone: data.phone,
              email: data.email,
              address: {
                placeId: undefined,
                streetNumber: '',
                streetName: '',
                streetType: '',
                suburb: '',
                state: '',
                postcode: '',
                fullAddress: undefined,
              },
              isSoleTrader: false,
            },
          },
        },
        {
          onSuccess: () => {
            addNotification({ title: 'Contact linked successfully.', severity: 'success' });
            handleClose();
          },
          onError: () => {
            addNotification({ title: 'Failed to link contact.', severity: 'error' });
          },
        }
      );
    })();
  }, [selection, handleSubmit, addContact, application, node, selectedKind.id, addNotification, handleClose]);

  const disableLinkContact = useMemo(() => !selection && !isDirty, [selection, isDirty]);

  return (
    <BaseDrawer
      open={open}
      title={`Add ${selectedKind.name}`}
      onClose={handleClose}
      primaryAction={{
        text: 'Link Contact',
        icon: LinkOutlined,
        onClick: handleLinkContact,
        buttonProps: {
          disabled: disableLinkContact,
        },
      }}
      secondaryAction={{
        text: 'Close',
        onClick: handleClose,
      }}
      disableContentPadding
      size={{ xs: '100%', sm: BaseDrawerSizes.lg }}
    >
      <Stack sx={{ px: 3, pb: 2 }}>
        <LayoutGrid container columnSpacing={3} rowSpacing={1} breakPoints={{ xs: 12, sm: 6 }}>
          <FieldWrapper
            fieldId={'firstName'}
            label={'First Name'}
            error={!!errors.firstName}
            errorMessage={errors.firstName?.message}
            renderField={(error) => <TextField id={'firstName'} {...register('firstName')} error={error} />}
          />

          <FieldWrapper
            fieldId={'lastName'}
            label={'Last Name'}
            error={!!errors.lastName}
            errorMessage={errors.lastName?.message}
            renderField={(error) => <TextField id={'lastName'} {...register('lastName')} error={error} />}
          />

          <FieldWrapper
            fieldId={'phone'}
            label={'Phone'}
            error={!!errors.phone}
            errorMessage={errors.phone?.message}
            renderField={(error, id) => (
              <MaskedPhoneField
                slotProps={{
                  htmlInput: {
                    autoComplete: 'off',
                  },
                }}
                id={id}
                name={'phone'}
                control={control}
                error={error}
              />
            )}
          />

          <FieldWrapper
            fieldId={'email'}
            label={'Email'}
            error={!!errors.email}
            errorMessage={errors.email?.message}
            renderField={(error) => <TextField id={'email'} {...register('email')} error={error} />}
          />
        </LayoutGrid>
      </Stack>

      <Divider />

      <AvailableContactsList
        control={control}
        contacts={mockContacts}
        selection={selection}
        onAddContact={handleReset}
        onContactSelect={handleSelectContact}
      />
    </BaseDrawer>
  );
};
