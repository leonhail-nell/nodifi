import { createSwatches } from './ColorUtility/createSwatches';
import type { PaletteConfig } from './ColorUtility/types';
/**
 * Provides global functions for setting CSS color variables.
 */
export interface ThemeType {
  primaryColour: string;
  secondaryColour: string;
  tertiaryColour: string;
  sidebarColour: string;
  sidebarTextColour: string;
  buttonColour?: string;
  buttonTextColour?: string;
}

export default class Color {
  public static setColorConfig(theme: ThemeType) {
    this.setPrimary(theme.primaryColour);
    this.setSecondary(theme.secondaryColour);
    this.setTertiary(theme.tertiaryColour);
    this.setSidebar(theme.sidebarColour);
    this.setSidebarText(theme.sidebarTextColour);
    this.setButton(theme.buttonColour || theme.primaryColour);
    this.setButtonText(theme.buttonTextColour || theme.secondaryColour);
  }

  public static setButton(color: string) {
    this.setColor('--button-color-tw', color);
  }

  public static setButtonText(color: string) {
    this.setColor('--button-text-color-tw', color);
  }
  /**
   * Set the primary color. This will change the color of all components
   * using this color.
   *
   * @param color The new primary color in hex format. E.g. "#000000".
   *
   * @throws Error When an invalid hex code is supplied.
   */
  public static setPrimary(color: string) {
    this.setColor('--primary-color-tw', color);
  }

  /**
   * Set the secondary color. This will change the color of all components
   * using this color.
   *
   * @param color The new secondary color in hex format. E.g. "#000000".
   *
   * @throws Error When an invalid hex code is supplied.
   */
  public static setSecondary(color: string) {
    this.setColor('--secondary-color-tw', color);
  }

  /**
   * Set the tertiary color. This will change the color of all components
   * using this color.
   *
   * @param color The new tertiary color in hex format. E.g. "#000000".
   *
   * @throws Error When an invalid hex code is supplied.
   */
  public static setTertiary(color: string) {
    this.setColor('--tertiary-color-tw', color);
  }

  /**
   * Set the sidebar color. This will change the color sidebar component
   * using this color.
   *
   * @param color The new sidebar color in hex format. E.g. "#000000".
   *
   * @throws Error When an invalid hex code is supplied.
   */
  public static setSidebar(color: string) {
    this.setColor('--sidebar-color-tw', color);
  }

  /**
   * Set the sidebar text color. This will change the color sidebar text
   * using this color.
   *
   * @param color The new sidebar text color in hex format. E.g. "#000000".
   *
   * @throws Error When an invalid hex code is supplied.
   */
  public static setSidebarText(color: string) {
    this.setColor('--sidebar-text-color-tw', color);
  }

  private static setColor(variable: string, color: string) {
    const hex = this.validateHexCode(color);
    const swatches = this.createSwatches({ value: hex.slice(1), valueStop: 500 });
    swatches.forEach((value) => {
      this.setCssVariable(`${variable}-${value.stop}`, this.convertHex(value.hex));
    });
  }

  public static convertHex(color: string): string {
    // Returns a formatted rgb string:
    // "(0-255) (0-255) (0-255)"
    return `${this.hex2Dec(color.substring(1, 3))} ${this.hex2Dec(color.substring(3, 5))} ${this.hex2Dec(
      color.substring(5)
    )}`;
  }

  private static validateHexCode(color: string) {
    if (!/^#[0-9A-F]{6}$/i.test(color)) {
      throw Error('Invalid hex code.');
    }
    return color;
  }

  private static hex2Dec(hex: string): number {
    return parseInt(hex, 16);
  }

  private static setCssVariable(key: string, value: string): void {
    document.documentElement.style.setProperty(key, value);
  }

  private static createSwatches(palette: PaletteConfig) {
    return createSwatches(palette);
  }
}
