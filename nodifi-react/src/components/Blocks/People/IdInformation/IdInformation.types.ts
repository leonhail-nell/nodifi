import { Dispatch, SetStateAction } from 'react';

export type IdInformationState = {
  driversLicence: boolean;
  medicare: boolean;
  passport: boolean;
  proofOfAge: boolean;
};

export interface IdInformationProps {
  state: IdInformationState;
  stateSetter: Dispatch<SetStateAction<IdInformationState>>;
}
