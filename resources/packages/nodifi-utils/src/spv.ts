import { NodifiEnumKindsPart } from '@nodifi/types';
import { CommercialEntitySchemaType } from '@nodifi/ui';
import { AddSpvRequest } from '@nodifi/ui/src/hooks/CommercialLending/Discovery/useAddSpv';
import { UseMutateFunction } from '@tanstack/react-query';

interface AddSpvProps {
  addSpvMutation: UseMutateFunction<
    App.ApplicationForms.RoleTree.Data.Responses.NodeData,
    unknown,
    AddSpvRequest,
    unknown
  >;
  data: CommercialEntitySchemaType;
  application?: string;
  onSuccess?: (data: App.ApplicationForms.RoleTree.Data.Responses.NodeData) => void;
  onError?: () => void;
}

export const addSpv = ({ addSpvMutation, data, application, onSuccess, onError }: AddSpvProps) => {
  return addSpvMutation(
    {
      application,
      data: {
        ...data,
        selectExisting: false,
        kindId: data.entityType ?? '',
        partKindId: NodifiEnumKindsPart.SpecialPurposeVehicle,
      },
    },
    {
      onSuccess: (data) => onSuccess?.(data),
      onError: () => onError?.(),
    }
  );
};

export const addExistingSpv = ({ addSpvMutation, data, application, onSuccess, onError }: AddSpvProps) => {
  return addSpvMutation(
    {
      application,
      data: {
        businessId: data.id,
        kindId: data.entityType ?? '',
        partKindId: NodifiEnumKindsPart.SpecialPurposeVehicle,
        purpose: data.purpose ?? '',
        selectExisting: true,
      },
    },
    {
      onSuccess: (data) => onSuccess?.(data),
      onError: () => onError?.(),
    }
  );
};
