import { AddPersonSchemaType, CommercialEntitySchemaType } from '@nodifi/ui';
import { AddBusinessRequest } from '@nodifi/ui/src/hooks/CommercialLending/Discovery/useAddBusiness';
import { AddPersonRequest } from '@nodifi/ui/src/hooks/CommercialLending/Discovery/useAddPerson';
import { UseMutateFunction } from '@tanstack/react-query';

interface addNewBusinessProps {
  addBusiness: UseMutateFunction<unknown, unknown, AddBusinessRequest, unknown>;
  data: CommercialEntitySchemaType;
  application?: string;
  node?: string;
  partKindId?: string;
  onSuccess?: () => void;
  onError?: () => void;
}

export const addNewBusiness = ({
  addBusiness,
  data,
  application,
  node,
  partKindId,
  onSuccess,
  onError,
}: addNewBusinessProps) => {
  return addBusiness(
    {
      application,
      node,
      data: {
        ...data,
        selectExisting: false,
        kindId: data.entityType ?? '',
        partKindId: partKindId,
      },
    },
    {
      onSuccess: () => onSuccess?.(),
      onError: () => onError?.(),
    }
  );
};

export const addExistingBusiness = ({
  addBusiness,
  data,
  application,
  node,
  partKindId,
  onSuccess,
  onError,
}: addNewBusinessProps) => {
  return addBusiness(
    {
      application,
      node,
      data: {
        businessId: data.id,
        kindId: data.entityType ?? '',
        partKindId: partKindId,
        selectExisting: true,
      },
    },
    {
      onSuccess: () => onSuccess?.(),
      onError: () => onError?.(),
    }
  );
};

interface AddNewPersonProps {
  addPerson: UseMutateFunction<unknown, unknown, AddPersonRequest, unknown>;
  data: AddPersonSchemaType;
  application?: string;
  node?: string;
  partKindId?: string;
  onSuccess?: () => void;
  onError?: () => void;
}

export const addNewPerson = ({
  addPerson,
  data,
  application,
  node,
  partKindId,
  onSuccess,
  onError,
}: AddNewPersonProps) => {
  return addPerson(
    {
      application,
      node,
      data: {
        ...data,
        selectExisting: false,
        partKindId: partKindId,
      },
    },
    {
      onSuccess: () => onSuccess?.(),
      onError: () => onError?.(),
    }
  );
};

export const addExistingPerson = ({
  addPerson,
  data,
  application,
  node,
  partKindId,
  onSuccess,
  onError,
}: AddNewPersonProps) => {
  return addPerson(
    {
      application,
      node,
      data: {
        personId: data.personId,
        partKindId: partKindId,
        selectExisting: true,
      },
    },
    {
      onSuccess: () => onSuccess?.(),
      onError: () => onError?.(),
    }
  );
};
