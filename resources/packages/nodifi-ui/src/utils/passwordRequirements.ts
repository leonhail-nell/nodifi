import { PasswordRequiremets, PasswordRequiremetsText } from '../constants';

export const passwordRequirements = (inputPassword?: string, confirmPassword?: string) => {
  return PasswordRequiremets.map((requirement) => {
    switch (requirement.text) {
      case PasswordRequiremetsText.matchPassword:
        return {
          ...requirement,
          valid: requirement.valid(inputPassword, confirmPassword),
        };
      default:
        return {
          ...requirement,
          valid: requirement.valid(inputPassword),
        };
    }
  });
};
